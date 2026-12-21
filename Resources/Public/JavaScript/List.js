/**
 * Frontend-Liste: clientseitige Suche und Bereichsfilter (ohne Seitenaufruf)
 * in Tabellen- und Kachelansicht sowie optionale Sortierung über die Tabellenheader.
 */
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('[data-sailingprojects-filter]');
    if (!form) {
        return;
    }

    var searchInput = form.querySelector('[data-sailingprojects-search]');

    // Enter / Submit darf die Seite nicht neu laden – es wird nur live gefiltert
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        applyFilter();
    });

    var table = document.querySelector('[data-sailingprojects-table]');
    var grid = document.querySelector('[data-sailingprojects-grid]');
    var items = [];
    if (table) {
        items = items.concat(Array.prototype.slice.call(table.querySelectorAll('tbody tr')));
    }
    if (grid) {
        items = items.concat(Array.prototype.slice.call(grid.querySelectorAll('.sailingprojects-card')));
    }
    var noresult = document.querySelectorAll('.sailingprojects-noresult');

    function applyFilter() {
        var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        var visible = 0;
        items.forEach(function (el) {
            // data-search enthaelt Projekttitel, Bereich und Personennamen; Fallback: sichtbarer Text
            var haystack = ((el.getAttribute('data-search') || '') + ' ' + el.textContent).toLowerCase();
            var match = q === '' || haystack.indexOf(q) !== -1;
            el.style.display = match ? '' : 'none';
            if (match) {
                visible++;
            }
        });
        noresult.forEach(function (el) {
            el.hidden = visible > 0;
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }
    applyFilter();

    // Optionale Sortierung über die Tabellenheader
    if (table) {
        var tbody = table.querySelector('tbody');
        var heads = table.querySelectorAll('thead th[data-sort-col]');
        var currentCol = -1;
        var asc = true;

        function cellValue(row, col) {
            if (col === 1) {
                var sd = row.querySelector('.sailingprojects-row__sortdate');
                if (sd) {
                    return sd.textContent.trim();
                }
            }
            var cell = row.cells[col];
            return cell ? cell.textContent.trim().toLowerCase() : '';
        }

        Array.prototype.forEach.call(heads, function (th) {
            th.addEventListener('click', function () {
                var col = parseInt(th.getAttribute('data-sort-col'), 10);
                if (currentCol === col) {
                    asc = !asc;
                } else {
                    currentCol = col;
                    asc = true;
                }
                Array.prototype.forEach.call(heads, function (h) {
                    h.classList.remove('sort-asc', 'sort-desc');
                });
                th.classList.add(asc ? 'sort-asc' : 'sort-desc');
                var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
                rows.sort(function (a, b) {
                    var av = cellValue(a, col);
                    var bv = cellValue(b, col);
                    var cmp = av < bv ? -1 : (av > bv ? 1 : 0);
                    return cmp * (asc ? 1 : -1);
                });
                rows.forEach(function (r) {
                    tbody.appendChild(r);
                });
            });
        });
    }
});
