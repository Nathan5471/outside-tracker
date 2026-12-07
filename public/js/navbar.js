const search = () => {
  const input = document.getElementById("userSearchInput").value.trim();
  if (input) {
    window.location.href = `/search/${encodeURIComponent(input)}`;
  }
};

document
  .getElementById("userSearchInput")
  .addEventListener("keypress", function (event) {
    if (event.key === "Enter") {
      event.preventDefault();
      search();
    }
  });
document
  .getElementById("userSearchButton")
  .addEventListener("click", function () {
    search();
  });
