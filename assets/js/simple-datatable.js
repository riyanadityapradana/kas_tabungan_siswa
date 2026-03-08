/* simple-datatable.js
   Very small DataTable-like implementation for basic paging, ordering, and search.
   Not feature-complete; enough to replace DataTables CDN for local use in this project.
*/
(function (window) {
  var simpleDataTable = {
    init: function (tableEl, opts) {
      if (!tableEl) return null;
      opts = opts || {};
      var language = opts.language || {};
      var pageLength = opts.pageLength || 10;
      var doPaging = opts.paging === undefined ? true : !!opts.paging;
      var doOrdering = opts.ordering === undefined ? true : !!opts.ordering;
      var showInfo = opts.info === undefined ? true : !!opts.info;

      var wrapper = document.createElement("div");
      wrapper.className = "sdt-wrapper";
      tableEl.parentNode.insertBefore(wrapper, tableEl);
      wrapper.appendChild(tableEl);

      var tbody = tableEl.tBodies[0];
      var rows = Array.from(tbody.rows);
      var currentFilter = "";
      var currentPage = 1;
      var currentOrder = { index: null, dir: "asc" };

      // search
      var searchInput = null;
      if (language.searchPlaceholder !== undefined) {
        searchInput = document.createElement("input");
        searchInput.type = "search";
        searchInput.className = "sdt-search";
        searchInput.placeholder = language.searchPlaceholder || "Search...";
        wrapper.insertBefore(searchInput, tableEl);
        searchInput.addEventListener("input", function () {
          currentFilter = this.value.toLowerCase();
          currentPage = 1;
          redraw();
        });
      }

      // info element
      var infoEl = document.createElement("div");
      infoEl.className = "sdt-info";
      if (showInfo) wrapper.appendChild(infoEl);

      // pagination controls
      var paginationEl = document.createElement("div");
      paginationEl.className = "sdt-pagination";
      if (doPaging) wrapper.appendChild(paginationEl);

      // ordering: attach click handlers to th
      if (doOrdering) {
        var thead = tableEl.tHead;
        if (thead && thead.rows.length) {
          var ths = Array.from(thead.rows[0].cells);
          ths.forEach(function (th, idx) {
            th.style.cursor = "pointer";
            th.addEventListener("click", function () {
              if (currentOrder.index === idx)
                currentOrder.dir = currentOrder.dir === "asc" ? "desc" : "asc";
              else {
                currentOrder.index = idx;
                currentOrder.dir = "asc";
              }
              currentPage = 1;
              redraw();
            });
          });
        }
      }

      function getVisibleRows() {
        var filtered = rows.filter(function (r) {
          if (!currentFilter) return true;
          return r.textContent.toLowerCase().indexOf(currentFilter) !== -1;
        });
        // ordering
        if (doOrdering && currentOrder.index !== null) {
          filtered.sort(function (a, b) {
            var aText =
              (a.cells[currentOrder.index] &&
                a.cells[currentOrder.index].textContent) ||
              "";
            var bText =
              (b.cells[currentOrder.index] &&
                b.cells[currentOrder.index].textContent) ||
              "";
            // attempt numeric compare
            var aNum = parseFloat(aText.replace(/[^0-9\-\.]/g, ""));
            var bNum = parseFloat(bText.replace(/[^0-9\-\.]/g, ""));
            if (!isNaN(aNum) && !isNaN(bNum)) {
              return currentOrder.dir === "asc" ? aNum - bNum : bNum - aNum;
            }
            return currentOrder.dir === "asc"
              ? aText.localeCompare(bText)
              : bText.localeCompare(aText);
          });
        }
        return filtered;
      }

      function redraw() {
        var filtered = getVisibleRows();
        var total = filtered.length;
        // paging
        var totalPages = doPaging
          ? Math.max(1, Math.ceil(total / pageLength))
          : 1;
        if (currentPage > totalPages) currentPage = totalPages;
        var start = doPaging ? (currentPage - 1) * pageLength : 0;
        var end = doPaging ? start + pageLength : total;

        // hide all rows
        rows.forEach(function (r) {
          r.style.display = "none";
        });
        // show page rows
        filtered.slice(start, end).forEach(function (r) {
          r.style.display = "";
        });

        // pagination controls (numbers)
        paginationEl.innerHTML = "";
        if (doPaging) {
          // prev
          var prev = document.createElement("button");
          prev.textContent =
            language.oPaginate && language.oPaginate.sPrevious
              ? language.oPaginate.sPrevious
              : "Prev";
          prev.disabled = currentPage <= 1;
          prev.addEventListener("click", function () {
            if (currentPage > 1) {
              currentPage--;
              redraw();
            }
          });
          paginationEl.appendChild(prev);
          // numbers
          for (var p = 1; p <= totalPages; p++) {
            var btn = document.createElement("button");
            btn.textContent = p;
            btn.className = p === currentPage ? "active" : "";
            (function (page) {
              btn.addEventListener("click", function () {
                currentPage = page;
                redraw();
              });
            })(p);
            paginationEl.appendChild(btn);
          }
          // next
          var next = document.createElement("button");
          next.textContent =
            language.oPaginate && language.oPaginate.sNext
              ? language.oPaginate.sNext
              : "Next";
          next.disabled = currentPage >= totalPages;
          next.addEventListener("click", function () {
            if (currentPage < totalPages) {
              currentPage++;
              redraw();
            }
          });
          paginationEl.appendChild(next);
        }

        // info
        if (showInfo) {
          var dispStart = total === 0 ? 0 : start + 1;
          var dispEnd = Math.min(end, total);
          var infoText = language.sInfo
            ? language.sInfo
            : "Showing _START_ to _END_ of _TOTAL_ entries";
          infoText = infoText
            .replace("_START_", dispStart)
            .replace("_END_", dispEnd)
            .replace("_TOTAL_", total);
          infoEl.textContent = infoText;
        }
      }

      // initial draw
      redraw();

      return { table: tableEl, redraw: redraw };
    },
  };
  window.simpleDataTable = simpleDataTable;
})(window);
