const modalOverlay = document.getElementById("modalOverlay");

const openModalBtns = document.querySelectorAll(".openModalBtn");

const entryInput = document.getElementById("entry_id");

openModalBtns.forEach(button => {

    button.addEventListener("click", function () {

        modalOverlay.style.display = "flex";

        entryInput.value = this.dataset.id;
    });

});


modalOverlay.addEventListener("click", function (e) {

    if (e.target === modalOverlay) {

        modalOverlay.style.display = "none";
    }
});