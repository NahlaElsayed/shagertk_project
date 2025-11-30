// جلب التوكن والمستخدم
const token = localStorage.getItem("authToken");
const user = JSON.parse(localStorage.getItem("user"));

// تهيئة الخريطة
const map = L.map("map").setView([30.0444, 31.2357], 6); // Default Egypt
L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
  attribution: "&copy; OpenStreetMap contributors",
}).addTo(map);

// متغير لتخزين العلامات
let markers = [];

// متغيرات للبحث عن المدن
let searchTimeout;
let selectedCoordinates = null;

// إضافة مستمع للنقر على الخريطة لملء الإحداثيات
map.on("click", function (e) {
  const lat = e.latlng.lat.toFixed(6);
  const lng = e.latlng.lng.toFixed(6);

  // تحديث الإحداثيات المحددة
  selectedCoordinates = { lat: parseFloat(lat), lng: parseFloat(lng) };

  // إظهار الإحداثيات في النموذج
  displayCoordinates(lat, lng, "تم تحديد الموقع من الخريطة");

  // تفعيل زر الإضافة
  enableSubmitButton();

  // إظهار رسالة للمستخدم
  showNotification("تم تحديد الإحداثيات من الخريطة", "success");
});

// جلب المناسبات مع الإحداثيات
async function loadMapEvents() {
  try {
    const response = await fetch("http://shagertk.kyani-web.com/api/family-map", {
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

        // إضافة Marker
        addMarkerToMap({
          name: event.name,
          city: event.city || "",
          description: event.description || "",
          latitude: lat,
          longitude: lon,
        });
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

// البحث عن المدن باستخدام Nominatim API
async function searchCities(query) {
  if (query.length < 2) {
    hideCitySuggestions();
    return;
  }

  showCityLoading();

  try {
    const response = await fetch(
      `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(
        query
      )}&limit=5&addressdetails=1&accept-language=ar,en`
    );
    const results = await response.json();

    hideCityLoading();
    displayCitySuggestions(results);
  } catch (error) {
    console.error("خطأ في البحث عن المدن:", error);
    hideCityLoading();
    hideCitySuggestions();
  }
}

// إظهار اقتراحات المدن
function displayCitySuggestions(results) {
  const suggestionsContainer = document.getElementById("citySearchResults");

  if (results.length === 0) {
    hideCitySuggestions();
    return;
  }

  let suggestionsHTML = "";
  results.forEach((result) => {
    const displayName = result.display_name;
    const parts = displayName.split(",");
    const cityName = parts[0].trim();
    const country = parts[parts.length - 1].trim();

    suggestionsHTML += `
      <div class="city-suggestion-item" onclick="selectCity('${result.lat}', '${
      result.lon
    }', '${cityName.replace(/'/g, "\\'")}')">
        <div class="city-suggestion-name">${cityName}</div>
        <div class="city-suggestion-country">${country}</div>
      </div>
    `;
  });

  suggestionsContainer.innerHTML = suggestionsHTML;
  suggestionsContainer.classList.remove("d-none");
}

// اختيار مدينة من الاقتراحات
function selectCity(lat, lng, cityName) {
  // تحديث حقل المدينة
  document.getElementById("locationCity").value = cityName;

  // تحديث الإحداثيات المحددة
  selectedCoordinates = { lat: parseFloat(lat), lng: parseFloat(lng) };

  // إظهار الإحداثيات
  displayCoordinates(lat, lng, `${cityName}`);

  // إخفاء الاقتراحات
  hideCitySuggestions();

  // تفعيل زر الإضافة
  enableSubmitButton();

  // إظهار رسالة للمستخدم
  showNotification(`تم تحديد موقع ${cityName}`, "success");
}

// إظهار الإحداثيات المحددة
function displayCoordinates(lat, lng, locationName) {
  const coordinatesDisplay = document.getElementById("coordinatesDisplay");
  const coordinatesText = document.getElementById("coordinatesText");

  coordinatesText.innerHTML = `
    <strong>${locationName}</strong><br>
    خط العرض: ${parseFloat(lat).toFixed(4)}<br>
    خط الطول: ${parseFloat(lng).toFixed(4)}
  `;

  coordinatesDisplay.style.display = "block";
}

// إخفاء عرض الإحداثيات
function hideCoordinatesDisplay() {
  document.getElementById("coordinatesDisplay").style.display = "none";
}

// إظهار تحميل البحث
function showCityLoading() {
  document.querySelector(".city-loading").classList.remove("d-none");
}

// إخفاء تحميل البحث
function hideCityLoading() {
  document.querySelector(".city-loading").classList.add("d-none");
}

// إخفاء اقتراحات المدن
function hideCitySuggestions() {
  document.getElementById("citySearchResults").classList.add("d-none");
}

// تفعيل زر الإضافة
function enableSubmitButton() {
  const submitBtn = document.getElementById("submitLocationBtn");
  const name = document.getElementById("locationName").value.trim();
  const city = document.getElementById("locationCity").value.trim();

  if (name && city && selectedCoordinates) {
    submitBtn.disabled = false;
    submitBtn.classList.remove("disabled");
  } else {
    submitBtn.disabled = true;
    submitBtn.classList.add("disabled");
  }
}

// تعطيل زر الإضافة
function disableSubmitButton() {
  const submitBtn = document.getElementById("submitLocationBtn");
  submitBtn.disabled = true;
  submitBtn.classList.add("disabled");
}

// إضافة موقع جديد
async function addNewLocation() {
  const name = document.getElementById("locationName").value.trim();
  const city = document.getElementById("locationCity").value.trim();
  const description = document
    .getElementById("locationDescription")
    .value.trim();

  // التحقق من صحة البيانات
  if (!name || !city || !selectedCoordinates) {
    showNotification("يرجى ملء جميع الحقول المطلوبة وتحديد الموقع", "error");
    return;
  }

  try {
    // إرسال البيانات إلى الخادم
    const response = await fetch(
      "http://shagertk.kyani-web.com/api/tree_creator/occasions",
      {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
        body: JSON.stringify({
          name: name,
          city: city,
          details: description,
          latitude: selectedCoordinates.lat,
          longitude: selectedCoordinates.lng,
          occasion_date: new Date().toISOString().split("T")[0], // تاريخ اليوم
          visibility: "public",
          category: "meeting" // فئة صحيحة
        }),
      }
    );

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || "فشل في إضافة الموقع");
    }

    const newLocation = await response.json();

    // إضافة العلامة إلى الخريطة
    addMarkerToMap({
      name: name,
      city: city,
      description: description,
      latitude: selectedCoordinates.lat,
      longitude: selectedCoordinates.lng,
    });

    // إغلاق النموذج وإعادة تعيينه
    const modal = bootstrap.Modal.getInstance(
      document.getElementById("addLocationModal")
    );
    modal.hide();
    resetForm();

    showNotification("تم إضافة الموقع بنجاح", "success");

    // إعادة تحميل المناسبات على الخريطة
    loadMapEvents();
  } catch (error) {
    console.error("خطأ في إضافة الموقع:", error);
    showNotification(error.message || "حدث خطأ أثناء إضافة الموقع", "error");
  }
}

// إضافة علامة إلى الخريطة
function addMarkerToMap(location) {
  const marker = L.marker([location.latitude, location.longitude]).addTo(map)
    .bindPopup(`
      <div class="custom-popup">
        <strong>${location.name}</strong><br>
        <small class="text-muted">${location.city}</small>
        ${
          location.description
            ? `<br><p class="mb-0 mt-1">${location.description}</p>`
            : ""
        }
      </div>
    `);

  markers.push(marker);
  return marker;
}

// إعادة تعيين النموذج
function resetForm() {
  document.getElementById("addLocationForm").reset();
  selectedCoordinates = null;
  hideCoordinatesDisplay();
  hideCitySuggestions();
  disableSubmitButton();
}

// إظهار الإشعارات
function showNotification(message, type = "info") {
  // إنشاء عنصر الإشعار
  const notification = document.createElement("div");
  notification.className = `alert alert-${
    type === "error" ? "danger" : type === "success" ? "success" : "info"
  } alert-dismissible fade show position-fixed`;
  notification.style.cssText = `
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  `;

  notification.innerHTML = `
    <i class="bi bi-${
      type === "error"
        ? "exclamation-triangle"
        : type === "success"
        ? "check-circle"
        : "info-circle"
    } me-2"></i>
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  `;

  document.body.appendChild(notification);

  // إزالة الإشعار تلقائياً بعد 5 ثوانٍ
  setTimeout(() => {
    if (notification.parentNode) {
      notification.remove();
    }
  }, 5000);
}

document.addEventListener("DOMContentLoaded", function () {
  loadMapEvents();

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

  // إضافة مستمع لإعادة تعيين النموذج عند إغلاق النافذة المنبثقة
  const addLocationModal = document.getElementById("addLocationModal");
  addLocationModal.addEventListener("hidden.bs.modal", function () {
    resetForm();
  });

  // إضافة مستمع للبحث في المدن
  const cityInput = document.getElementById("locationCity");
  cityInput.addEventListener("input", function (e) {
    const query = e.target.value.trim();

    // إلغاء البحث السابق
    if (searchTimeout) {
      clearTimeout(searchTimeout);
    }

    // إعادة تعيين الإحداثيات عند تغيير النص
    selectedCoordinates = null;
    hideCoordinatesDisplay();
    disableSubmitButton();

    // بدء بحث جديد بعد تأخير
    searchTimeout = setTimeout(() => {
      searchCities(query);
    }, 500);
  });

  // إضافة مستمع لحقل اسم الموقع
  const nameInput = document.getElementById("locationName");
  nameInput.addEventListener("input", enableSubmitButton);

  // إخفاء الاقتراحات عند النقر خارجها
  document.addEventListener("click", function (e) {
    if (
      !e.target.closest(".city-suggestions") &&
      !e.target.closest("#locationCity")
    ) {
      hideCitySuggestions();
    }
  });

  // منع إرسال النموذج بالضغط على Enter
  document
    .getElementById("addLocationForm")
    .addEventListener("submit", function (e) {
      e.preventDefault();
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
