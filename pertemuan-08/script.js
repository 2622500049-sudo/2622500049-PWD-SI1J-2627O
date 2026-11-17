
// FITUR PENCARIAN ARTIKEL
const search = document.getElementById("search");
const cards = document.querySelectorAll(".card");

search.addEventListener("input", function () {
    const keyword = search.value.toLowerCase();

    cards.forEach(function (card) {
        const text = card.innerText.toLowerCase();

        if (text.includes(keyword)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});

// FORM KONTAK
const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", function (event) {
    event.preventDefault();

    alert("Terima kasih! Pesan Anda berhasil diisi.");

    contactForm.reset();
});
