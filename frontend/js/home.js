const profileModal = document.getElementById("profileModal");
const openProfile = document.getElementById("openProfile");
const closeProfile = document.querySelector(".close");

openProfile.onclick = () => {
  profileModal.style.display = "flex";
};

closeProfile.onclick = () => {
  profileModal.style.display = "none";
};

window.onclick = (e) => {
  if (e.target === profileModal) {
    profileModal.style.display = "none";
  }
};
