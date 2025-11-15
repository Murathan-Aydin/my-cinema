function createTableCell(content) {
    const td = document.createElement("td");
    td.textContent = content;
    return td;
}

function createTableRow(value) {
    const tr = document.createElement("tr");

    const cellValues = [
        value.lastname,
        value.firstname,
        value.email,
        value.birthdate,
    ];

    cellValues.forEach((content) => {
        const td = createTableCell(content);
        tr.appendChild(td);
    });

    const tdAction = document.createElement("td");
    const buttonOpen = document.createElement("button");
    buttonOpen.id = `open-${value.iduser}`;
    buttonOpen.textContent = "Ouvrir";
    buttonOpen.className =
        "action-btn px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105";

    tdAction.appendChild(buttonOpen);
    tr.appendChild(tdAction);

    return tr;
}

function fetchData() {
    const url = "../storage/query/member/getMembers.php";
    fetch(url)
        .then((reponse) => reponse.json())
        .then((dataDecode) => {
            dataDecode.data.forEach((value) => {
                const tbody = document.querySelector("#tbody");
                const tr = createTableRow(value);
                tbody.append(tr);
            });
            openUser(dataDecode);
        })
        .catch((error) => {
            console.error("Erreur lors de la récupération des données:", error);
        });
}

function fetchSearchData(formData) {
    const url = "../storage/query/member/getMembersByName.php";
    fetch(url, {
        method: "POST",
        body: formData,
    })
        .then((data) => {
            return data.json();
        })
        .then((dataDecode) => {
            const tbody = document.querySelector("#tbody");
            tbody.innerHTML = "";

            dataDecode.data.forEach((value) => {
                const tbody = document.querySelector("#tbody");
                const tr = createTableRow(value);
                tbody.append(tr);
            });
            openUser(dataDecode);
        })
        .catch((error) => {
            console.error("Erreur lors de la récupération des données:", error);
        });
}

function fetchModalData(user) {
    const url = `../storage/query/member/getModalData.php?user=${user.iduser}`;
    fetch(url)
        .then((response) => response.json())
        .then((data) => {
            const tbody = document.querySelector("#history");
            tbody.innerHTML = "";
            console.log(data);
            data.forEach((value) => {
                console.log("foreach ", value);
                const tr = document.createElement("tr");
                const tdTitle = document.createElement("td");
                const tdSalle = document.createElement("td");
                const tdEtage = document.createElement("td");
                const tdDuration = document.createElement("td");
                const tdBirthdate = document.createElement("td");

                tdTitle.textContent = `${value.movieTitle}`;
                tr.append(tdTitle);
                tdSalle.textContent = `${value.salle}`;
                tr.append(tdSalle);
                tdEtage.textContent = `${value.etage}`;
                tr.append(tdEtage);
                tdDuration.textContent = `${value.duration}`;
                tr.append(tdDuration);
                tdBirthdate.textContent = `${value.birthdate}`;
                tr.append(tdBirthdate);

                tbody.append(tr);
            });
        })
        .catch((error) => {
            console.log("Error : ", error);
        });
}

function openUser(dataDecode) {
    dataDecode.data.forEach((user) => {
        const buttonOpen = document.querySelector(`#open-${user.iduser}`);
        const modal = document.querySelector("#modal");
        const bgModal = document.querySelector("#bgModal");
        const modalClose = document.querySelector("#modalClose");

        //
        const userName = document.querySelector("#userName");
        const userEmail = document.querySelector("#userEmail");
        const userAge = document.querySelector("#userAge");
        const userAdress = document.querySelector("#userAdress");

        buttonOpen.addEventListener("click", (e) => {
            fetchModalData(user);
            userName.textContent = user.lastname + " " + user.firstname;
            userEmail.textContent = user.email;
            userAge.textContent = user.birthdate;
            userAdress.textContent = user.address;

            modal.style.display = "block";
            bgModal.style.display = "block";
        });

        modalClose.addEventListener("click", (e) => {
            modal.style.display = "none";
            bgModal.style.display = "none";
        }),
            bgModal.addEventListener("click", (e) => {
                modal.style.display = "none";
                bgModal.style.display = "none";
            });
    });
}

document.addEventListener("DOMContentLoaded", (e) => {
    const form = document.querySelector("#form");
    const nameSearch = document.querySelector("#name");
    const selects = document.querySelector("#select");
    const resetBtn = document.querySelector("#resetBtn");
    const tbody = document.querySelector("#tbody");

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        if (!nameSearch.value.trim() && !selects.value) {
            return;
        }

        const formData = new FormData(form);

        formData.append("nameSearch", nameSearch.value);
        formData.append("select", selects.value);

        fetchSearchData(formData);
    });

    resetBtn.addEventListener("click", (e) => {
        e.preventDefault();
        form.reset();
        tbody.innerHTML = "";
        fetchData();
    });

    fetchData();
});
