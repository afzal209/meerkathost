  document.addEventListener("DOMContentLoaded", function () {
      const navbar = document.getElementById("fixedR");
      const saleBar = document.querySelector(".sale_banner");
      const triggerPx = 80;

      if (!navbar || !saleBar) return;

      const originalSaleDisplay = getComputedStyle(saleBar).display;

      function updateHeader() {
        if (window.scrollY > triggerPx) {
          saleBar.style.display = "none";
          navbar.classList.add("navbar-scrolled-fixed");
          document.body.style.paddingTop = navbar.offsetHeight + "px";
        } else {
          saleBar.style.display = originalSaleDisplay;
          navbar.classList.remove("navbar-scrolled-fixed");
          document.body.style.paddingTop = "0";
        }
      }
      
      
      
document.getElementById("btnCode").addEventListener("click", function () {

    const code = document.getElementById("couponCode").innerText;

    navigator.clipboard.writeText(code);

    Swal.fire({
        icon: 'success',
        title: 'Successful',
        text: 'Coupon has been copied to clipboard!',
        confirmButtonText: 'OK',
        background: '#2b2f36',
        color: '#ffffff',
        confirmButtonColor: '#1873D3'
    });

});

      window.addEventListener("scroll", updateHeader);
      window.addEventListener("resize", updateHeader);
      updateHeader();

      const countDownDate = new Date("May 30, 2026 00:00:00").getTime();

      setInterval(function () {
        const now = Date.now();
        const distance = countDownDate - now;

        if (distance <= 0) {
          saleBar.style.display = "none";
          return;
        }

        document.getElementById("sale-d").textContent = Math.floor(distance / 86400000);
        document.getElementById("sale-h").textContent = Math.floor((distance % 86400000) / 3600000);
        document.getElementById("sale-m").textContent = Math.floor((distance % 3600000) / 60000);
        document.getElementById("sale-s").textContent = Math.floor((distance % 60000) / 1000);
      }, 1000);
    });