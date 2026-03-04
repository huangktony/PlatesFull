const cities = [
  "Austin",
  "San Diego",
  "New York",
  "Dallas",
  "The Hamptons",
  "Fredericksburg",
  "New Braunfels",
  "Boston",
  "Virginia Beach",
  "Ashburn",
  "San Antonio"
];

let index = 0;
const citySpan = document.getElementById("city");

setInterval(() => {
  citySpan.classList.add("fade-out");

  setTimeout(() => {
    index = (index + 1) % cities.length;
    citySpan.textContent = cities[index];
    citySpan.classList.remove("fade-out");
    citySpan.classList.add("fade-in");
  }, 250); // ⬅ was 500
}, 2000); // ⬅ was 2500

