let currentPage = 1;
let isSearching = false;
let currentSearchFormData = null;

function createTableCell(content) {
    const td = document.createElement("td");
    td.innerHTML = content;
    return td;
}

function createTableRow(value) {
    const tr = document.createElement("tr");
    const cellValues = [
        value.titleMovie,
        value.directorName,
        value.genreName,
        value.nameDistributor,
        value.Movieduration,
        value.movieRealseDate,
        value.ageRating,
    ];

    cellValues.forEach((content) => {
        const td = createTableCell(content);
        tr.appendChild(td);
    });
    return tr;
}

function pagination(totalPages) {
    const pagination = document.querySelector("#pagination");
    pagination.innerHTML = "";

    const prevButton = document.createElement("button");
    prevButton.innerHTML = "<<";
    prevButton.disabled = currentPage === 1;
    prevButton.addEventListener("click", () => {
        currentPage--;
        if (isSearching && currentSearchFormData) {
            fetchSearchData(currentSearchFormData, currentPage);
        } else {
            fetchData(currentPage);
        }
    });
    pagination.appendChild(prevButton);

    const nextButton = document.createElement("button");
    nextButton.innerHTML = ">>";
    nextButton.disabled = currentPage === totalPages;
    nextButton.addEventListener("click", () => {
        if (currentPage < totalPages) {
            currentPage++;
            if (isSearching && currentSearchFormData) {
                fetchSearchData(currentSearchFormData, currentPage);
            } else {
                fetchData(currentPage);
            }
        }
    });
    pagination.appendChild(nextButton);
}

function fetchSearchData(formData, page = 1) {
    const nameSearch = document.querySelector("#nameSearch");
    const inputSelects = document.querySelector("#select");
    const url = `../storage/query/getMovieByFiltre.php?page=${page}`;
    isSearching = true;
    currentSearchFormData = formData;
    formData.append("page", page);

    fetch(url, {
        method: "POST",
        body: formData,
    })
        .then((data) => {
            return data.json();
        })
        .then((jsonDecode) => {
            tbody.innerHTML = "";
            nameSearch.value = "";
            inputSelects.value = "";

            jsonDecode.data.forEach((value) => {
                const tr = createTableRow(value);
                tbody.appendChild(tr);
            });

            pagination(jsonDecode.meta.totalPages);
        })
        .catch((error) => {
            console.error("Erreur lors de la récupération des données:", error);
        });
}

function fetchData(page = 1) {
    const url = `../storage/query/getMovieAll.php?page=${page}`;
    isSearching = false;

    fetch(url)
        .then((response) => response.json())
        .then((data) => {
            tbody.innerHTML = "";
            console.log(data);
            data.data.forEach((value) => {
                const tr = createTableRow(value);
                tbody.appendChild(tr);
            });

            pagination(data.meta.totalPages);
        })
        .catch((error) => {
            console.error("Erreur lors de la récupération des données:", error);
        });
}

document.addEventListener("DOMContentLoaded", (e) => {
    e.preventDefault();

    const form = document.querySelector("#form");
    const nameSearch = document.querySelector("#nameSearch");
    const inputSelects = document.querySelector("#select");
    const selectAll = document.querySelector("#selectAll");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const tbody = document.querySelector("tbody");

    // Gestion des boutons de filtre
    filterButtons.forEach((button) => {
        button.addEventListener("click", (e) => {
            // Retirer la classe active de tous les boutons
            filterButtons.forEach((btn) => btn.classList.remove("active"));
            // Ajouter la classe active au bouton cliqué
            button.classList.add("active");

            // Si c'est le bouton "Tous", réinitialiser
            if (button.id === "selectAll") {
                form.reset();
                isSearching = false;
                currentPage = 1;
                tbody.innerHTML = "";
                fetchData(currentPage);
            } else {
                // Définir le type de filtre dans le champ caché
                const filterType = button.getAttribute("data-filter");
                inputSelects.value = filterType;
                // Focus sur le champ de recherche
                nameSearch.focus();
            }
        });
    });

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const name = nameSearch.value;
        const select = inputSelects.value;

        if (!select && name) {
            // Si aucun filtre n'est sélectionné mais qu'il y a une recherche, utiliser "nom" par défaut
            inputSelects.value = "nom";
        }

        const formData = new FormData(form);
        formData.append("nameSearch", name);
        formData.append("select", inputSelects.value || "nom");

        currentPage = 1;
        fetchSearchData(formData, currentPage);
    });

    fetchData(currentPage);
});
