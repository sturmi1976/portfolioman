document.addEventListener("DOMContentLoaded", function () {

    const grid = document.querySelector(".shuffle-container"); 

    if (!grid) return;

    const shuffleInstance = new Shuffle(grid, {
        itemSelector: ".shuffle-item",
        speed: 600,
        easing: "cubic-bezier(.25,.8,.25,1)"
    });

    document.querySelectorAll(".filter-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            document.querySelectorAll(".filter-btn")
                .forEach(b => b.classList.remove("active"));

            this.classList.add("active");

            const filter = this.dataset.filter;

            shuffleInstance.filter(
                filter === "all"
                    ? Shuffle.ALL_ITEMS
                    : filter
            );
        });

    });

});