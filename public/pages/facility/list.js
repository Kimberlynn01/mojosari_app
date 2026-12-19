let table;

$(() => {
    $.fn.dataTable.ext.errMode = "none";
    $("#table-data").on("error.dt", (e, settings, techNote, message) => {
        console.error("DataTables error:", message);
    });

    const cell =
        "px-4 py-3 text-start text-sm whitespace-nowrap text-gray-700 dark:text-gray-400";
    const actionsTpl = document.getElementById("tpl-actions").innerHTML;

    table = $("#table-data").DataTable({
        language: {
            processing: "",
            zeroRecords: "",
            emptyTable: "",
        },
        paging: true,
        pageLength: 10,
        lengthChange: false,
        searching: true,
        serverSide: true,
        processing: true,
        ordering: false,
        info: true,
        dom: "rt",
        ajax: {
            url: BASE_URL + "dashboard/facility/datatable",
            type: "GET",
            dataType: "json",
            error: (xhr) => {
                console.error(
                    "Datatable AJAX gagal:",
                    xhr.status,
                    xhr.responseText,
                );
                notifyError(
                    `Gagal memuat data (HTTP ${xhr.status}). Cek console/laravel.log.`,
                );
            },
        },
        createdRow: (row) =>
            row.classList.add(
                "h-16",
                "border-b",
                "border-gray-100",
                "dark:border-gray-800",
            ),
        drawCallback: () => {
            renderPagination();
            renderEmptyState();
        },
        columns: [
            {
                data: "DT_RowIndex",
                searchable: false,
                className:
                    "py-3 ps-5 text-start text-sm whitespace-nowrap text-gray-700 sm:ps-6 dark:text-gray-400",
            },
            {
                data: "name",
                className:
                    "px-4 py-3 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90",
            },
            {
                data: "description",
                className:
                    "px-4 py-3 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90",
                render: (data, type) => {
                    if (type === "display" && data && data.length > 17) {
                        return `<span title="${data}">${data.substring(0, 17)}...</span>`;
                    }
                    return data ?? "-";
                },
            },
            {
                data: "image_paths",
                orderable: false,
                searchable: false,
                className: cell,
                render: (paths) => renderImages(paths),
            },
            {
                data: "address",
                className:
                    "px-4 py-3 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90",
            },
            {
                data: "id",
                searchable: false,
                className: "py-3 pe-5 text-end whitespace-nowrap sm:pe-6",
                render: (id) =>
                    actionsTpl
                        .replaceAll("__ID__", id)
                        .replaceAll(
                            "__URL__",
                            BASE_URL + "dashboard/facility/edit/" + id,
                        ),
            },
        ],
    });

    let searchTimer;
    $("#search-input").on("input", function () {
        clearTimeout(searchTimer);
        const val = this.value;
        searchTimer = setTimeout(() => table.search(val).draw(), 400);
    });

    $("#page-nav").on("click", "[data-page]", function (e) {
        e.preventDefault();
        if (this.getAttribute("aria-disabled") === "true") return;
        table.page(parseInt(this.dataset.page, 10) - 1).draw("page");
    });

    $("#table-data").on("click", ".btn-delete", function () {
        const id = $(this).data("id");
        const row = table.row($(this).closest("tr")).data();

        const node = showAlert(
            "confirm",
            "Hapus Fasilitas?",
            `Data "${row?.name ?? ""}" akan dihapus permanen beserta gambarnya.`,
            false,
        );
        const confirmBtn = node.querySelector(".alert-confirm");

        node.querySelector(".alert-cancel").onclick = () => node.remove();
        confirmBtn.onclick = () => {
            confirmBtn.disabled = true;
            $.post(
                BASE_URL + "dashboard/facility/delete",
                { id, _method: "DELETE" },
                (res) => {
                    node.remove();
                    if (res.status) {
                        notifySuccess(res.message || "Data berhasil dihapus.");
                        table.ajax.reload(null, false);
                    }
                },
            ).fail(() => {
                node.remove();
                notifyError("Gagal menghapus data.");
            });
        };
    });
});

function renderImages(paths) {
    const list = Array.isArray(paths) ? paths : Object.values(paths ?? {});
    if (!list.length)
        return '<span class="text-sm text-gray-400">Belum ada gambar</span>';

    const placeholder = `${BASE_URL}assets/images/logo/placeholder.jpeg`;
    const max = 3;
    const shown = list
        .slice(0, max)
        .map((p) => {
            const src = p ? `${BASE_URL}storage/${p}` : placeholder;
            return `<img src="${src}" onerror="this.onerror=null;this.src='${placeholder}';" alt="" loading="lazy" class="size-10 rounded-full border-2 border-white object-cover dark:border-gray-900" />`;
        })
        .join("");
    const extra =
        list.length > max
            ? `<span class="flex size-10 items-center justify-center rounded-full border-2 border-white bg-gray-100 text-xs font-medium text-gray-600 dark:border-gray-900 dark:bg-gray-800 dark:text-gray-300">+${list.length - max}</span>`
            : "";
    return `<div class="flex -space-x-2">${shown}${extra}</div>`;
}

function pageList(current, total) {
    if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
    if (current <= 4) return [1, 2, 3, 4, 5, "…", total];
    if (current >= total - 3)
        return [1, "…", total - 4, total - 3, total - 2, total - 1, total];
    return [1, "…", current - 1, current, current + 1, "…", total];
}

function renderPagination() {
    const wrap = document.getElementById("pagination");
    const nav = document.getElementById("page-nav");
    const infoEl = document.getElementById("page-info");
    if (!wrap || !nav) return;

    const info = table.page.info();
    const current = info.page + 1;
    const total = Math.max(info.pages, 1);
    const { link, active, disabled } = wrap.dataset;

    infoEl.textContent = info.recordsDisplay
        ? `Menampilkan ${info.start + 1}–${info.end} dari ${info.recordsDisplay} data`
        : "";

    const chevL =
        '<svg class="size-4" viewBox="0 0 20 20" fill="none"><path d="M12.5 5l-5 5 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    const chevR =
        '<svg class="size-4" viewBox="0 0 20 20" fill="none"><path d="M7.5 5l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    const prevOff = current <= 1;
    const nextOff = current >= total;

    const btn = (page, cls, html, off = false, extra = "") =>
        `<a href="#" data-page="${page}" class="${cls}" ${off ? 'aria-disabled="true"' : ""} ${extra}>${html}</a>`;

    const numbers = pageList(current, total)
        .map((p) =>
            p === "…"
                ? '<span class="px-2 text-gray-500">…</span>'
                : btn(
                      p,
                      p === current ? active : link,
                      p,
                      false,
                      p === current ? 'aria-current="page"' : "",
                  ),
        )
        .join("");

    nav.innerHTML =
        btn(
            current - 1,
            prevOff ? disabled : link,
            chevL,
            prevOff,
            'aria-label="Sebelumnya"',
        ) +
        `<div class="hidden items-center gap-1.5 sm:flex">${numbers}</div>` +
        `<span class="px-2 text-sm font-medium text-gray-700 sm:hidden dark:text-gray-400">${current}/${total}</span>` +
        btn(
            current + 1,
            nextOff ? disabled : link,
            chevR,
            nextOff,
            'aria-label="Berikutnya"',
        );
}

function renderEmptyState() {
    const cell = document.querySelector("#table-data td.dataTables_empty");
    if (!cell) return;

    const info = table.page.info();
    const searching = table.search() !== "";
    const node = document
        .getElementById("tpl-empty")
        .content.firstElementChild.cloneNode(true);

    node.querySelector(".empty-title").textContent = searching
        ? "Data tidak ditemukan"
        : "Belum ada data Fasilitas";
    node.querySelector(".empty-desc").textContent = searching
        ? "Coba ubah kata kunci pencarian Anda."
        : 'Klik "+ Tambah Fasilitas" untuk menambahkan data pertama.';

    cell.innerHTML = "";
    cell.appendChild(node);
}

function showAlert(type, title, message, autoClose = true) {
    const tpl = document.getElementById(`tpl-alert-${type}`);
    if (!tpl) {
        alert(message);
        return null;
    }
    const node = tpl.content.firstElementChild.cloneNode(true);
    node.querySelector(".alert-title").textContent = title;
    node.querySelector(".alert-message").textContent = message;

    const area = document.getElementById("alert-area");
    area.innerHTML = "";
    area.appendChild(node);
    node.scrollIntoView({ behavior: "smooth", block: "center" });

    if (autoClose) setTimeout(() => node.remove(), 5000);
    return node;
}

function notifySuccess(message) {
    showAlert("success", "Berhasil", message);
}

function notifyError(message) {
    showAlert("error", "Gagal", message);
}
