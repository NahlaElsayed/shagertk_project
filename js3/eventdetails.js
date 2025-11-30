const params = new URLSearchParams(window.location.search);
const occasionId = params.get("id");
const token = localStorage.getItem("authToken");

if (!occasionId) {
  alert("حدث خطأ: لم يتم اختيار مناسبة");
  window.location.href = "userevents.html";
}

// ✅ التحقق من صلاحية الدخول
function checkAuth() {
  if (!token || !user || user.role !== "tree_creator") {
    window.location.href = "login.html";
  }
}

async function loadOccasionDetails() {
  try {
    const response = await fetch(
      `http://shagertk.kyani-web.com/api/tree_creator/occasion-details/${occasionId}`,
      {
        method: "GET",
        headers: {
          Accept: "application/json",
          Authorization: `Bearer ${token}`,
        },
      }
    );

    if (!response.ok) throw new Error("فشل تحميل بيانات المناسبة");

    const occasion = await response.json();

    // تحديث الصفحة بالبيانات
    const coverImage = document.getElementById("cover_image");
    if (occasion.cover_image) {
      coverImage.src = occasion.cover_image;
    } else {
      coverImage.src = "images/tree 1.png";
    }
    document.querySelector(".content h3").textContent = occasion.name;
    document.querySelector(".content p.text-muted").textContent = new Date(
      occasion.occasion_date
    ).toLocaleDateString("ar-EG", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric",
    });
    document.getElementById("occasionDetails").textContent = occasion.details;

    // categories
    const categoriesContainer = document.getElementById("categoriesContainer");
    categoriesContainer.innerHTML = "";
    const categoryMap = {
      occasion: "سنوي",
      meeting: "اجتماع",
      familiar: "عائلي",
    };
    if (occasion.category) {
      const span = document.createElement("span");
      span.className = "tag btn";
      span.style =
        "color: rgba(39, 58, 65, 1); font-size: 20px; background-color: rgba(39, 58, 65, 0.05); padding: .5rem; border-radius: 4px;";
      span.textContent = categoryMap[occasion.category] || occasion.category;
      categoriesContainer.appendChild(span);
    }

    document.querySelectorAll(".share-btn").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const platform = btn.dataset.platform;
        const url = encodeURIComponent(window.location.href); // رابط المناسبة الحالية
        const text = encodeURIComponent(
          document.querySelector(".content h3").textContent
        ); // عنوان المناسبة

        let shareUrl = "";

        switch (platform) {
          case "facebook":
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
          case "twitter":
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
            break;
          case "whatsapp":
            shareUrl = `https://api.whatsapp.com/send?text=${text}%20${url}`;
            break;
          case "linkedin":
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            break;
        }

        window.open(shareUrl, "_blank", "width=600,height=400");
      });
    });

    const mapContainer = document.getElementById("map");
    if (occasion.latitude && occasion.longitude) {
      const map = L.map(mapContainer).setView(
        [occasion.latitude, occasion.longitude],
        13
      );
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors",
      }).addTo(map);
      L.marker([occasion.latitude, occasion.longitude]).addTo(map);
    }
  } catch (err) {
    console.error(err);
    alert("فشل في تحميل بيانات المناسبة");
  }
}

document.addEventListener("DOMContentLoaded", function () {
  loadOccasionDetails();

  // Sidebar toggle
  const sidebar = document.getElementById("sidebar");
  const toggler = document.querySelector(".navbar-toggler");
  const closeBtn = document.getElementById("close");

  toggler?.addEventListener("click", () => {
    sidebar.classList.toggle("show");
  });

  closeBtn?.addEventListener("click", () => {
    sidebar.classList.remove("show");
  });
});

// active class
document.querySelectorAll(".sidebar li").forEach((li) => {
  li.addEventListener("click", () => {
    document
      .querySelectorAll(".sidebar li")
      .forEach((item) => item.classList.remove("active"));
    li.classList.add("active");
  });
  // ** كود تسجيل الخروج خارج اللوب **
  document
    .querySelector(".nav-link.text-danger")
    .addEventListener("click", async function (e) {
      e.preventDefault();

      const token = localStorage.getItem("authToken");

      if (!token) {
        window.location.href = "login.html";
        return;
      }

      try {
        const response = await fetch("http://shagertk.kyani-web.com/api/logout", {
          method: "POST",
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });

        if (response.ok) {
          localStorage.removeItem("authToken");
          localStorage.removeItem("user");
          window.location.href = "login.html";
        } else {
          alert("فشل تسجيل الخروج");
        }
      } catch (error) {
        alert("خطأ في الاتصال بالسيرفر");
      }
    });
});
