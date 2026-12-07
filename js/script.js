// Get search and category elements
const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");

// Get all menu cards
const menuCards = document.querySelectorAll(".menu-card");

// Filter menu items
function filterMenu() {
  const searchValue = searchInput.value.toLowerCase();
  const categoryValue = categoryFilter.value;

  menuCards.forEach((card) => {
    const itemName = card.dataset.name.toLowerCase();
    const itemCategory = card.dataset.category;

    const matchesSearch = itemName.includes(searchValue);

    const matchesCategory =
      categoryValue === "all" || itemCategory === categoryValue;

    if (matchesSearch && matchesCategory) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

// Listen for user actions
searchInput.addEventListener("input", filterMenu);
categoryFilter.addEventListener("change", filterMenu);
