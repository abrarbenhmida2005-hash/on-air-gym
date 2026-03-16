function join() {
  document.getElementById("subscribe").scrollIntoView({
    behavior: "smooth",
  });
}

document.getElementById("gymForm").addEventListener("submit", function (e) {
  e.preventDefault();

  alert(
    "🔥 Welcome to ON AIR GYM!\nYour membership request has been sent.\nWe will contact you soon!"
  );
});
