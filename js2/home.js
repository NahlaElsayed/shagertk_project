const token = localStorage.getItem("authToken");
const user = JSON.parse(localStorage.getItem("user"));

function updateUIBasedOnAuth() {
  const token = localStorage.getItem("authToken");
  const before = document.getElementById("before");
  const after = document.getElementById("after");

  if (before && after) {
    before.style.display = token ? "none" : "flex";
    after.style.display = token ? "flex" : "none";
  }
}

function checkUserStatus() {
  const hasTreeData = localStorage.getItem("hasTreeData") === "true";
  const userRole = localStorage.getItem("userRole");

  const familyTreeSection = document.getElementById("family-tree-section");
  const treeCreatorWelcome = document.getElementById("treeCreatorWelcome");
  const userWelcome = document.getElementById("userWelcome");

  // إخفاء جميع الأقسام أولاً
  familyTreeSection.style.display = "none";
  treeCreatorWelcome.style.display = "none";
  userWelcome.style.display = "none";

  // تحديد القسم الظاهر
  if (hasTreeData) {
    familyTreeSection.style.display = "block";
  } else if (userRole === "tree_creator") {
    treeCreatorWelcome.style.display = "block";
  } else {
    userWelcome.style.display = "block";
  }
}

window.onload = function () {
  const before = document.getElementById("before");
  const after = document.getElementById("after");

  updateUIBasedOnAuth();
  checkUserStatus();

  // إعادة قراءة البيانات من localStorage للتأكد من أحدث البيانات
  const currentToken = localStorage.getItem("authToken");
  const currentUser = JSON.parse(localStorage.getItem("user"));

  if (currentToken) {
    if (before) before.style.display = "none";
    if (after) after.style.display = "flex";

    // إذا كان المستخدم له role = "user", اعرض المناسبات الثابتة
    if (currentUser && currentUser.role === "user") {
      console.log("تحميل المناسبات الثابتة للمستخدم العادي");
      loadStaticOccasions();
    } else {
      console.log("تحميل المناسبات الديناميكية للمستخدم المتقدم");
      loadOccasions();
    }
  } else {
    if (before) before.style.display = "flex";
    if (after) after.style.display = "none";
    console.log("تحميل المناسبات الثابتة للمستخدم غير المسجل");
    loadStaticOccasions(); // تحميل المناسبات الثابتة
  }
};

const container = document.getElementById("occasionsContainer");

function formatDate(dateString) {
  const date = new Date(dateString);
  const options = {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
  };

  return date.toLocaleDateString("ar-EG", options).replace("،", " ,");
}

async function loadOccasions() {
  try {
    const res = await fetch("http://127.0.0.1:8000/api/occasions", {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
        "Content-Type": "application/json",
      },
    });

    const occasions = await res.json();
    container.innerHTML = ""; // تفريغ القديم

    if (occasions.length === 0) {
      container.innerHTML = `
        <div class="col-12">
          <div class="alert alert-info text-center">
            <h5>لا توجد مناسبات لعرضها</h5>
            <p>لم يتم إنشاء أي مناسبات بعد. يمكنك إضافة مناسبات جديدة من لوحة التحكم.</p>
          </div>
        </div>
      `;
      return;
    }

    occasions.forEach((o) => {
      container.innerHTML += `
        <div class="col-md-4 col-lg-4">
          <div class="photo-card my-3">
            <img src="${
              o.cover_image
                ? "http://127.0.0.1:8000/storage/" + o.cover_image
                : "images/Frame 1410126302.png"
            }" class="img-fluid">
            <div class="body">
              <p class="photo-title">${o.details}</p>
              <p class="photo-date"><span>    <img src="images/uiw_date (1).png" alt="" style="width: 24px; height: 24px; ">
</span>${formatDate(o.occasion_date)}</p>
            </div>
          </div>
        </div>
      `;
    });
  } catch (err) {
    console.error("خطأ في جلب المناسبات:", err);
    container.innerHTML = `
      <div class="col-12">
        <div class="alert alert-danger text-center">
          <h5>خطأ في تحميل المناسبات</h5>
          <p>حدث خطأ أثناء تحميل المناسبات. يرجى المحاولة مرة أخرى.</p>
        </div>
      </div>
    `;
  }
}

// المناسبات الثابتة
function loadStaticOccasions() {
  container.innerHTML = `
    <div class="col-md-4 col-lg-4">
      <div class="photo-card my-3">
        <img src="images/de6269f8495c9e1e3c9d10d517503b73266b35db.jpg" alt="" class="img-fluid">
        <div class="body">
          <p class="photo-title">اجتماع عائلي - قبيلة بني تميم</p>
          <p class="photo-date text-muted">2025, 30 يونيو - 12:20 ص</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-4">
      <div class="photo-card my-3">
        <img src="images/da84cac83443fa1e5a0ec89f2c6716b444d2173f.jpg" alt="" class="img-fluid">
        <div class="body">
          <p class="photo-title">نزهة عائلية - قبيلة شمر</p>
          <p class="photo-date text-muted">2025, 30 يونيو - 12:20 ص</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-4">
      <div class="photo-card my-3">
        <img src="images/1e457e8dda5958b753ae72e997605762fe02d0a1.jpg" alt="" class="img-fluid">
        <div class="body">
          <p class="photo-title">مصيف عائلي - قبيلة مطير</p>
          <p class="photo-date text-muted">2025, 30 يونيو - 12:20 ص</p>
        </div>
      </div>
    </div>
  `;
}

function formatCustomDate(dateString) {
  const date = new Date(dateString);
  const optionsDate = { year: "numeric", month: "long", day: "numeric" };
  const optionsTime = { hour: "2-digit", minute: "2-digit", hour12: true };

  const formattedDate = date.toLocaleDateString("ar-EG", optionsDate);
  const formattedTime = date.toLocaleTimeString("ar-EG", optionsTime);

  return `${formattedDate} - ${formattedTime}`;
}

// ✅ بيانات الأخبار الثابتة للصفحة الرئيسية
const staticHomeNewsData = [
  {
    id: "home_static_1",
    title: "اجتماع عائلي - قبيلة بني تميم",
    published_at: "2025-06-30T00:20:00",
    image: "images/Frame 38.png",
  },
  {
    id: "home_static_2",
    title: "ندوة ثقافية لقبيلة شمر حول توثيق الأنساب",
    published_at: "2025-05-17T00:00:00",
    image: "images/Frame 39.png",
  },
  {
    id: "home_static_3",
    title: "قبيلة العتيبي تحتفل بقدوم مولود جديد في أحد فروعها",
    published_at: "2025-06-30T00:20:00",
    image: "images/Frame 39 (1).png",
  },
];

// ✅ دالة لعرض الأخبار الثابتة في الصفحة الرئيسية
function displayStaticHomeNews() {
  const container = document.querySelector(
    ".blogs .container .row.align-items-center"
  );
  if (!container) return;

  // إنشاء HTML للأخبار الثابتة كـ كاردات متساوية
  let html = "";
  
  staticHomeNewsData.forEach((newsItem) => {
    html += `
      <div class="col-md-4 col-lg-4">
        <div class="photo-card my-3">
          <img src="${newsItem.image}" alt="" class="img-fluid">
          <div class="body">
            <h5 class="photo-title">${newsItem.title}</h5>
            <p class="photo-date">
              <img src="images/uiw_date (1).png" alt="" style="width: 24px; height: 24px;">
              ${formatCustomDate(newsItem.published_at)}
            </p>
          </div>
        </div>
      </div>
    `;
  });

  container.innerHTML = html;
}

async function loadNews() {
  try {
    // إعادة قراءة البيانات من localStorage للتأكد من أحدث البيانات
    const currentToken = localStorage.getItem("authToken");
    const currentUser = JSON.parse(localStorage.getItem("user"));

    console.log("Home - Token:", currentToken ? "موجود" : "غير موجود");
    console.log("Home - User:", currentUser);
    console.log("Home - User Role:", currentUser?.role);

    // إذا لم يكن هناك token أو user، أو إذا كان المستخدم له role = "user"
    if (!currentToken || !currentUser || currentUser.role === "user") {
      console.log(
        "المستخدم له role = user أو غير مسجل دخول → عرض الأخبار الثابتة"
      );
      displayStaticHomeNews();
      return;
    }

    const res = await fetch("http://127.0.0.1:8000/api/news_show", {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
      },
    });

    if (!res.ok) {
      console.log("فشل في جلب الأخبار → عرض الأخبار الثابتة");
      displayStaticHomeNews();
      return;
    }

    const responseData = await res.json();
    const news = responseData.data || [];

    if (!news || news.length === 0) {
      console.log("مفيش أخبار في الداتا → عرض رسالة لا توجد بيانات");
      displayNoNewsMessage();
      return;
    }

    // عرض الأخبار الديناميكية للمستخدمين الآخرين
    displayDynamicHomeNews(news);
  } catch (error) {
    console.log("Error:", error);
    displayStaticHomeNews();
  }
}

// ✅ دالة لعرض رسالة عدم وجود أخبار في الصفحة الرئيسية
function displayNoNewsMessage() {
  const container = document.querySelector(
    ".blogs .container .row.align-items-center"
  );
  if (!container) return;

  let html = `
    <div class="col-12">
      <div class="alert alert-info">
        <h5>لا توجد أخبار لعرضها</h5>
        <p>لم يتم إنشاء أي أخبار بعد. يمكنك إضافة أخبار جديدة من لوحة التحكم.</p>
      </div>
    </div>
  `;

  container.innerHTML = html;
}

// ✅ دالة لعرض الأخبار الديناميكية في الصفحة الرئيسية
function displayDynamicHomeNews(news) {
  const container = document.querySelector(
    ".blogs .container .row.align-items-center"
  );
  if (!container) return;

  let html = "";

  if (news.length > 0) {
    // عرض جميع الأخبار كـ كاردات متساوية
    for (let i = 0; i < Math.min(news.length, 3); i++) {
      html += `
        <div class="col-md-4 col-lg-4">
          <div class="photo-card my-3">
            <img src="${
              news[i].image
                ? "http://127.0.0.1:8000/storage/" + news[i].image
                : "images/Frame 38.png"
            }" alt="" class="img-fluid">
            <div class="body">
              <h5 class="photo-title">${
                news[i].title || news[i].full_description
              }</h5>
              <p class="photo-date">
                <img src="images/uiw_date (1).png" alt="" style="width: 24px; height: 24px;">
                ${formatDate(news[i].published_at)}
              </p>
            </div>
          </div>
        </div>
      `;
    }
  } else {
    // في حالة عدم وجود أخبار، اعرض رسالة عدم وجود بيانات
    displayNoNewsMessage();
    return;
  }

  container.innerHTML = html;
}

// استدعاء
loadNews();

// تهيئة الخريطة
const map = L.map("map").setView([30.0444, 31.2357], 6); // Default Egypt
L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
  attribution: "&copy; OpenStreetMap contributors",
}).addTo(map);

async function loadMapEvents() {
  try {
    const response = await fetch("http://127.0.0.1:8000/api/family-map", {
      headers: {
        Accept: "application/json",
        Authorization: `Bearer ${token}`,
      },
    });

    if (!response.ok) {
      console.error("فشل في تحميل المناسبات:", await response.text());
      return;
    }

    const events = await response.json();

    events.forEach((event) => {
      if (event.latitude && event.longitude) {
        const lat = parseFloat(event.latitude);
        const lon = parseFloat(event.longitude);

        L.marker([lat, lon]).addTo(map).bindPopup(`
          <strong>${event.name}</strong><br>
          ${event.city || ""}
        `);
      }
    });

    // ضبط الخريطة لتظهر كل العلامات
    if (events.length > 0) {
      const group = new L.featureGroup(
        events.map((e) =>
          L.marker([parseFloat(e.latitude), parseFloat(e.longitude)])
        )
      );
      map.fitBounds(group.getBounds().pad(0.3));
    }
  } catch (err) {
    console.error("حدث خطأ أثناء تحميل المناسبات:", err);
  }
}

// اختيار الكود حسب الرول
const mapToken = localStorage.getItem("authToken");
const mapUser = JSON.parse(localStorage.getItem("user"));

if (!mapUser || mapUser.role === "user") {
  // المستخدم العادي أو غير مسجل دخول → ماركرز ثابتة
  console.log("عرض الخريطة الثابتة للمستخدم العادي");
  const markers = [
    { name: "الرياض", coords: [24.774265, 46.738586] },
    { name: "المدينة", coords: [24.524654, 39.569184] },
    { name: "جدة", coords: [21.485811, 39.192505] },
    { name: "القصيم", coords: [26.326, 43.975] },
    { name: "حائل", coords: [27.5114, 41.7208] },
  ];

  markers.forEach((marker) => {
    L.marker(marker.coords).addTo(map).bindPopup(marker.name);
  });

  // تركيز الخريطة على الماركرز
  const group = new L.featureGroup(markers.map((m) => L.marker(m.coords)));
  map.fitBounds(group.getBounds().pad(0.3));
} else {
  // المستخدمون الآخرون (admin, tree_creator, family_member, etc.) → بيانات ديناميكية
  console.log("عرض الخريطة الديناميكية للمستخدم المتقدم");
  loadMapEvents();
}

document
  .getElementById("contactForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault(); // يمنع الفورم من إعادة التحميل

    const token = localStorage.getItem("authToken"); // لو مستخدم Sanctum

    const formData = {
      name: this.name.value,
      email: this.email.value,
      subject: this.subject.value,
      message: this.message.value,
    };

    try {
      // عرض رسالة تحميل (يمكن إضافتها لتحسين التجربة)
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = "جاري الإرسال...";
      submitBtn.disabled = true;

      const res = await fetch("http://127.0.0.1:8000/api/contact", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify(formData),
      });

      const data = await res.json();
      if (res.ok) {
        // إخفاء الفورم وعرض رسالة النجاح
        this.style.display = "none";
        document.getElementById("successMessage").style.display = "block";
      } else {
        alert(data.message || "حدث خطأ");
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      }
    } catch (err) {
      console.error(err);
      alert("حدث خطأ في الاتصال بالسيرفر");
      const submitBtn = this.querySelector('button[type="submit"]');
      submitBtn.textContent = "إرسال الرسالة";
      submitBtn.disabled = false;
    }
  });

// إضافة وظيفة الزر للعودة إلى النموذج
document.getElementById("backButton").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById("contactForm").style.display = "block";
  document.getElementById("successMessage").style.display = "none";
  document.getElementById("contactForm").reset();
});

async function updateFooterSettings() {
  const token = localStorage.getItem("authToken");
  if (!token) return; // إذا لم يكن هناك توكن، نتوقف

  try {
    const response = await fetch("http://127.0.0.1:8000/api/admin/settings", {
      method: "GET",
      headers: { Authorization: `Bearer ${token}` },
    });

    if (!response.ok) throw new Error("فشل تحميل إعدادات Footer");

    const settings = await response.json();

    document.getElementById("description").textContent =
      settings.platform_description ||
      "منصة رقمية تجمع القبائل والعائلات في مكان واحد، تتيح لك بناء شجرة عائلتك، استكشاف الجذور، متابعة المناسبات، والتواصل مع مجتمعك بكل سهولة.";
    document.getElementById("footerPhone").textContent =
      settings.support_phone || "+966 59 533 8665";
    document.getElementById("footerEmail").textContent =
      settings.support_email || "shaigratech@gmail.com";

    document.getElementById("footerYoutube").href = settings.youtube || "#";
    document.getElementById("footerTwitter").href = settings.twitter || "#";
    document.getElementById("footerInstagram").href = settings.instagram || "#";
    document.getElementById("footerFacebook").href = settings.facebook || "#";

    console.log("تم تحديث إعدادات Footer بنجاح");
  } catch (error) {
    console.error("خطأ في تحديث Footer:", error);
  }
}

// نجعل الدالة متاحة في جميع الصفحات
window.updateFooterSettings = updateFooterSettings;

updateFooterSettings();

async function updateHeaderProfileImage() {
  const token = localStorage.getItem("authToken");
  const user = JSON.parse(localStorage.getItem("user"));
  const headerImg = document.querySelector(".profile");

  if (!headerImg) return;

  try {
    if (user && token) {
      const response = await fetch(
        `http://127.0.0.1:8000/api/user-profiles/${user.id}`,
        {
          method: "GET",
          headers: {
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (!response.ok) throw new Error("فشل في جلب البيانات");

      const data = await response.json();
      const userData = data.profile ?? data.user ?? data;

      if (userData.profile_picture) {
        headerImg.src = `http://127.0.0.1:8000/storage/${userData.profile_picture}`;
      } else {
        headerImg.src = "../images/image (25).png"; // صورة افتراضية
      }
    } else {
      headerImg.src = "../images/image (25).png"; // صورة افتراضية لو مش عامل تسجيل دخول
    }
  } catch (error) {
    console.error("خطأ في تحميل صورة الهيدر:", error);
    headerImg.src = "../images/image (25).png";
  }
}

updateHeaderProfileImage();
