document.addEventListener('DOMContentLoaded', (e) => {
    e.preventDefault();
    const buttons = document.querySelectorAll('.buttonSelect');
    const inputSelect = document.querySelector('#select');

    const listSelect = [
        "",
        "genre",
        "distributor",
        "name"
    ]

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => {
            buttons.forEach(btn => btn.classList.remove('active'));
            inputSelect.value = inputSelect.value = "";
            inputSelect.value = inputSelect.value + listSelect[index];
            button.classList.add('active');
        });
    });

    

});