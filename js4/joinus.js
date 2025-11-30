const token = localStorage.getItem("authToken");

function updateUIBasedOnAuth() {
  const token = localStorage.getItem("authToken");
  const before = document.getElementById("before");
  const after = document.getElementById("after");

  if (before && after) {
    before.style.display = token ? "none" : "flex";
    after.style.display = token ? "flex" : "none";
  }
}

window.onload = function () {
  const before = document.getElementById("before");
  const after = document.getElementById("after");

  updateUIBasedOnAuth();

  if (token) {
    if (before) before.style.display = "none";
    if (after) after.style.display = "flex";
  } else {
    if (before) before.style.display = "flex";
    if (after) after.style.display = "none";
  }
};

async function updateFooterSettings() {
  const token = localStorage.getItem("authToken");
  if (!token) return; // إذا لم يكن هناك توكن، نتوقف

  try {
    const response = await fetch(
      "https://shagertk.kyani-web.com/api/admin/settings",
      {
        method: "GET",
        headers: { Authorization: `Bearer ${token}` },
      }
    );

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

const successAlert = document.getElementById("successAlert");
const errorAlert = document.getElementById("errorAlert");

// دالة لعرض رسائل التنبيه
function showAlert(alertElement, message) {
  alertElement.textContent = message;
  alertElement.style.display = "block";

  // إخفاء الرسالة بعد 5 ثوانٍ
  setTimeout(() => {
    alertElement.style.display = "none";
  }, 5000);
}

function updateUIBasedOnAuth() {
  const token = localStorage.getItem("authToken");
  const before = document.getElementById("before");
  const after = document.getElementById("after");

  if (before && after) {
    before.style.display = token ? "none" : "flex";
    after.style.display = token ? "flex" : "none";
  }
}

window.onload = function () {
  updateUIBasedOnAuth();
  updateHeaderProfileImage();
};

async function updateHeaderProfileImage() {
  const token = localStorage.getItem("authToken");
  const user = JSON.parse(localStorage.getItem("user"));
  const headerImg = document.querySelector(".profile");

  if (!headerImg) return;

  try {
    if (user && token) {
      const response = await fetch(
        `https://shagertk.kyani-web.com/api/user-profiles/${user.id}`,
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
        headerImg.src = `https://shagertk.kyani-web.com/storage/${userData.profile_picture}`;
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

document
  .getElementById("activityForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    // إخفاء أي رسائل تنبيه سابقة
    successAlert.style.display = "none";
    errorAlert.style.display = "none";

    const data = {
      user_name: document.getElementById("user_name").value,
      user_email: document.getElementById("user_email").value,
      user_phone: document.getElementById("user_phone").value,
      family_name: document.getElementById("family_name").value,
      user_message: document.getElementById("user_message").value,
    };

    try {
      const response = await fetch(
        "https://shagertk.kyani-web.com/api/activities",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
          body: JSON.stringify(data),
        }
      );

      if (!response.ok) {
        const errorText = await response.text();
        console.error("Server error:", errorText);
        showAlert(errorAlert, "خطأ في إرسال البيانات: " + response.status);
        return;
      }

      const result = await response.json();

      // عرض رسالة النجاح
      showAlert(successAlert, result.message || "تم إرسال طلبك بنجاح!");

      // مسح النموذج بعد الإرسال الناجح
      document.getElementById("activityForm").reset();
    } catch (err) {
      console.error(err);
      showAlert(errorAlert, "حدث خطأ أثناء إرسال الطلب");
    }
  });
