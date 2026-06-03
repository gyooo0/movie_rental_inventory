function openSidebar() {
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("content");
  const open = document.getElementById("opensidebar");
  const close = document.getElementById("closesidebar");

  sidebar.style.width = "250px";
  sidebar.style.display = "block";
  sidebar.style.transition = "all 0.5s ease"
  content.style.marginLeft = "250px";
  content.style.transition = "all 0.5s ease"
  open.style.display = "none";
  close.style.display = "block";
}

function closeSidebar() {
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("content");
  const open = document.getElementById("opensidebar");
  const close = document.getElementById("closesidebar");

  sidebar.style.width = "0";
  sidebar.style.transition = "all 0.5s ease"
  content.style.marginLeft = "0";
  content.style.transition = "all 0.5s ease"
  open.style.display = "inline-block";
  close.style.display = "none";
}
function logOut(){
    if(confirm("Are you sure you want to logout?")){
      window.history.forward();
      window.location.replace("../logout.php");
    }
}
