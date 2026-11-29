// 1. Change paragraph text
function changeText() {
  document.getElementById("demo").innerHTML = "You clicked the button! 🎉";
}

// 2. Change background color randomly
function changeBackground() {
  const colors = ["#f39c12", "#8e44ad", "#27ae60", "#e74c3c", "#3498db", "#1abc9c"];
  const randomColor = colors[Math.floor(Math.random() * colors.length)];
  document.body.style.backgroundColor = randomColor;
}

// 3. Hide and Show text
function toggleText() {
  const paragraph = document.getElementById("demo");
  if (paragraph.style.display === "none") {
    paragraph.style.display = "block";
  } else {
    paragraph.style.display = "none";
  }
}

// 4. Display current date and time
function showDateTime() {
  const now = new Date();
  document.getElementById("demo").innerHTML = "Current Date & Time: " + now;
}

// 5. Counter example
let count = 0;
function increaseCounter() {
  count++;
  document.getElementById("demo").innerHTML = "Counter: " + count;
}

// 6. Change text color randomly
function changeTextColor() {
  const colors = ["#e74c3c", "#8e44ad", "#2ecc71", "#f39c12", "#2980b9"];
  const randomColor = colors[Math.floor(Math.random() * colors.length)];
  document.getElementById("demo").style.color = randomColor;
}

// 7. Change font style randomly
function changeFontStyle() {
  const fonts = ["Arial", "Georgia", "Courier New", "Verdana", "Times New Roman", "Tahoma"];
  const randomFont = fonts[Math.floor(Math.random() * fonts.length)];
  document.getElementById("demo").style.fontFamily = randomFont;
}

// 8. Reset everything
function resetDemo() {
  const paragraph = document.getElementById("demo");
  paragraph.innerHTML = "This is a paragraph.";
  paragraph.style.color = "#34495e";
  paragraph.style.fontFamily = "Arial";
  document.body.style.backgroundColor = "#f4f6f8";
  count = 0;
}
