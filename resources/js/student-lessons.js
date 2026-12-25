document.addEventListener("DOMContentLoaded", function () {
    const filterButtons = document.querySelectorAll(
        ".sl-filter-buttons button",
    );
    const lessonItems = document.querySelectorAll(".sl-lesson-item");

    filterButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const filter = this.dataset.filter;

            filterButtons.forEach((item) => item.classList.remove("active"));
            this.classList.add("active");

            lessonItems.forEach((lesson) => {
                const status = lesson.dataset.status;

                lesson.style.display =
                    filter === "all" || status === filter ? "flex" : "none";
            });
        });
    });
});
