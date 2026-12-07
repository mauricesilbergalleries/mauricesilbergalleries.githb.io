<picture>
  <!-- Small screen image (≤600px) -->
  <source srcset="images/banner4.jpg" media="(max-width: 600px)">

  <!-- Default large screen image -->
  <img src="images/banner8.jpg" alt="Maurice Silber and Paintings" class="banner-img">
</picture>

<style>
  /* Make the image responsive */
  .banner-img {
    width: 100%;
    height: auto;
  }
</style>

<!-- Hamburger Button (for small screens) -->
<center>
<button class="hamburger" onclick="toggleMenu()" style="padding: 5px; margin: 0;">
    <div class="menu-text" style="font-size: 18px; font-weight: bold; padding: 0; margin: 0; line-height: 1;"><img src="images/menu.png"></div>
</button>
</center>

<center>
        <span class="title-large">&nbsp;Maurice&nbsp;Silber&nbsp;Galleries&nbsp;</span><br>
        <span class="title-medium">A Celebration of the Life and Work of Artist Maurice&nbsp;Silber (1922&#8209;1995)</span><br>

    <p>
        <!--font face="arial, helvetica"><i><b>Best viewed on a tablet or computer screen.</b></i></font-->
    </p>
</center>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu">
    <a href="http://mauricesilbergalleries.com">Home</a>
    <a href="biography.php">Biography</a>
    <a href="gallery.php">Gallery</a>
    <a href="http://mauricesilbergalleries.com/AmericanArtistWatercolorPage.php">American Artist Magazine</a>
    <a href="family-photos.php">Family Photos</a>
    <a href="contact.php">Contact</a>
    <span class="menu-header">Maurice Silber Essays:</span> <!-- Inert section header -->
    <a href="photography.php">&nbsp;&nbsp;&nbsp;&nbsp;Photography</a>
    <a href="military-service.php">&nbsp;&nbsp;&nbsp;&nbsp;Military Service</a>
    <a href="architecture-and-design.php">&nbsp;&nbsp;&nbsp;&nbsp;Architecture and Design</a>
    <a href="business.php">&nbsp;&nbsp;&nbsp;&nbsp;Business</a>
    <a href="jewelry-design-and-manufacture.php">&nbsp;&nbsp;&nbsp;&nbsp;Jewelry Design and Manufacture</a>
    <a href="teaching-and-art.php">&nbsp;&nbsp;&nbsp;&nbsp;Teaching and Art</a>
</div>

<!-- Large Screen Menu (Original) -->
<ul class="menu">
    <li><a href="index.php">Home</a></li>
    <li><a href="biography.php">Biography</a></li>
    <li><a href="gallery.php">Gallery</a></li>
<li><a href="http://mauricesilbergalleries.com/AmericanArtistWatercolorPage.php">American Artist Magazine</a></li>
<li><a href="family-photos.php">Family Photos</a></li>
    <li>
        <a href="#">Essays</a>
        <ul class="submenu">
            <li><a href="photography.php">Photography</a></li>
            <li><a href="military-service.php">Military Service</a></li>
            <li><a href="architecture-and-design.php">Architecture and Design</a></li>
            <li><a href="business.php">Business</a></li>
            <li><a href="jewelry-design-and-manufacture.php">Jewelry Design</a></li>
            <li><a href="teaching-and-art.php">Teaching and Art</a></li>
        </ul>
    </li>
    <li><a href="contact.php">Contact</a></li>
</ul>

<script>
    function toggleMenu() {
        var menu = document.getElementById("mobile-menu");
        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    }
</script>
