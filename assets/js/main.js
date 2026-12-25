const menu = document.querySelector('.menu-toggle');
const links = document.querySelector('.nav-links');
console.log(links);
if (menu && links) {
  menu.addEventListener('click', () => {
    const open = links.classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
  });
}

const cards = document.querySelectorAll("#tripCards .trip-card");
const pagination = document.getElementById("pagination");

const cardsPerPage = 6;

let currentPage = 1;

const totalPages = Math.ceil(cards.length / cardsPerPage);

function displayCards() {

    const start = (currentPage - 1) * cardsPerPage;
    const end = start + cardsPerPage;

    cards.forEach((card, index) => {

        if (index >= start && index < end) {
            card.style.display = "";
        } else {
            card.style.display = "none";
        }

    });

    displayPagination();
}

function displayPagination() {

    pagination.innerHTML = "";

    if (totalPages <= 1) {
        return;
    }

    const prevBtn = document.createElement("button");

    prevBtn.textContent = "Précédent";
    prevBtn.disabled = currentPage === 1;

    prevBtn.addEventListener("click", () => {
        currentPage--;
        displayCards();
    });

    pagination.appendChild(prevBtn);

    for (let i = 1; i <= totalPages; i++) {

        const button = document.createElement("button");

        button.textContent = i;

        if (i === currentPage) {
            button.classList.add("active");
        }

        button.addEventListener("click", () => {
            currentPage = i;
            displayCards();
        });

        pagination.appendChild(button);
    }

    const nextBtn = document.createElement("button");

    nextBtn.textContent = "Suivant";
    nextBtn.disabled = currentPage === totalPages;

    nextBtn.addEventListener("click", () => {
        currentPage++;
        displayCards();
    });

    pagination.appendChild(nextBtn);
}

displayCards();