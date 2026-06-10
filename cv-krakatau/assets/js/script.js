const NOMOR_WA = "6281366480875";

// Navbar scroll
const navbar = document.getElementById("navbar");

if (navbar) {
  window.addEventListener("scroll", () => {
    navbar.classList.toggle("scrolled", window.scrollY > 60);
  });
}

// Mobile menu
const ham = document.getElementById("hamburger");
const menu = document.getElementById("mobileMenu");

if (ham && menu) {
  ham.addEventListener("click", () => {
    menu.classList.toggle("open");
  });
} 

function closeMobile() {
  menu.classList.remove("open");
}

// Scroll reveal
const reveals = document.querySelectorAll(".reveal");

const obs = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add("visible");
      }
    });
  },
  { threshold: 0.12 },
);

reveals.forEach((r) => obs.observe(r));

// Form submit → kirim ke WhatsApp
function handleSubmit(e) {
  e.preventDefault();

  const form = e.target;

  // Ambil nilai form
  const nama = form.querySelector('input[type="text"]').value.trim();
  const wa = form.querySelector('input[type="tel"]').value.trim();
  const email = form.querySelector('input[type="email"]').value.trim();
  const layanan = form.querySelector("select").value;
  const pesan = form.querySelector("textarea").value.trim();

  // Validasi sederhana
  if (!nama || !wa || !layanan || !pesan) {
    alert("Mohon lengkapi semua data terlebih dahulu.");
    return;
  }

  // Simpan status bahwa user sudah menghubungi WA
 sessionStorage.setItem("sudahKontak", "true");

  // Aktifkan form testimoni
  const formTesti = document.querySelector("#testimoni-form form");

  if (formTesti) {
    formTesti.style.opacity = "1";
    formTesti.style.pointerEvents = "auto";
  }

  // Susun pesan WhatsApp
  const teks = `Halo CV. Krakatau, saya ingin memesan/bertanya:

 *Nama*     : ${nama}
 *No. WA*   : ${wa}
 *Email*    : ${email || "-"}
 *Layanan*  : ${layanan}
 *Pesan*    :
${pesan}

Mohon informasinya, terima kasih!`;

  // Buka WhatsApp
  const url = `https://wa.me/${NOMOR_WA}?text=${encodeURIComponent(teks)}`;
  window.open(url, "_blank");

  // Toast notifikasi
  const toast = document.getElementById("toast");

  toast.style.transform = "translateY(0)";
  toast.style.opacity = "1";

  setTimeout(() => {
    toast.style.transform = "translateY(100px)";
    toast.style.opacity = "0";
  }, 3500);

  // Reset form
  form.reset();
}

// Eligibilitas testimoni divalidasi sepenuhnya di sisi server (PHP),
// berdasarkan status pembayaran pesanan customer yang sedang login.