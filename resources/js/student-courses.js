document.addEventListener("DOMContentLoaded", function () {
    const filterButtons = document.querySelectorAll(".smc-filters button");
    const courseCards = document.querySelectorAll(".smc-course-card");

    filterButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const filter = this.textContent.trim().toLowerCase();

            // Update active button
            filterButtons.forEach((item) => {
                item.classList.remove("active");
            });

            this.classList.add("active");

            // Filter course cards
            courseCards.forEach((card) => {
                const progress = Number(card.dataset.progress);

                if (
                    filter === "all" ||
                    (filter === "in progress" && progress < 100) ||
                    (filter === "completed" && progress === 100)
                ) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });
});
