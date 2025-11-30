let currentPage = 1;
let totalPages = 1;
let users = [];
const token = localStorage.getItem("authToken");

// Get API URL from Laravel config or use default
const API_URL = window.Laravel?.apiUrl || '/api';
const BASE_URL = window.Laravel?.baseUrl || '';

// دالة مساعدة لتصحيح مسارات الصور
function getCorrectImageUrl(imagePath) {
  if (!imagePath) return null;
  
  // إذا كان المسار يبدأ بـ /storage/ فهو من Laravel
  if (imagePath.startsWith('/storage/')) {
    return `${BASE_URL}${imagePath}`;
  }
  
  // إذا كان مسار كامل، استخدمه كما هو
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
    return imagePath;
  }
  
  // مسار نسبي، أضف Laravel server
  // إذا كان المسار يحتوي على /storage/ بالفعل، لا تضيفه مرة أخرى
  if (imagePath.includes('/storage/')) {
    return `${BASE_URL}/${imagePath}`;
  }
  
  return `${BASE_URL}/storage/${imagePath}`;
}

// تحقق من التوكن والصلاحية
function checkAuth() {
  const user = JSON.parse(localStorage.getItem("user") || '{}');
  if (!token || !user || user.role !== "admin") {
    window.location.href = "/login";
  }
}

// البحث - مع debounce لتحسين الأداء
let searchTimeout;
const searchInput = document.querySelector(".search-input");
if (searchInput) {
  searchInput.addEventListener("input", (e) => {
    const searchValue = e.target.value.trim();
    
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    // Set new timeout to delay API call
    searchTimeout = setTimeout(() => {
      currentPage = 1;
      fetchUsers(searchValue, currentPage);
    }, 300); // Wait 300ms after user stops typing
  });
}

// جلب المستخدمين من السيرفر
async function fetchUsers(search = "", page = 1) {
  try {
    const params = new URLSearchParams();
    if (search) {
      params.append('search', search);
    }
    params.append('page', page);

    const response = await fetch(
      `${API_URL}/admin/users?${params.toString()}`,
      {
        headers: {
          Accept: "application/json",
          Authorization: `Bearer ${localStorage.getItem("authToken")}`,
        },
      }
    );

    if (!response.ok) {
      if (response.status === 401 || response.status === 403) {
        localStorage.removeItem("authToken");
        localStorage.removeItem("user");
        window.location.href = "/login";
        return;
      }
      throw new Error("فشل في جلب البيانات");
    }
    
    const data = await response.json();

    users = data.data || [];
    totalPages = data.last_page || 1;
    currentPage = data.current_page || 1;

    updatePaginationInfo(data.from || 0, data.to || 0, data.total || 0);
    renderUsers(users);
  } catch (error) {
    console.error("Error:", error);
    alert("حدث خطأ أثناء تحميل البيانات");
  }
}

async function loadSettings() {
  try {
    const response = await fetch(`${API_URL}/admin/settings`, {
      method: "GET",
      headers: { 
        Authorization: `Bearer ${token}`,
        Accept: "application/json"
      },
    });

    if (!response.ok) throw new Error("فشل تحميل الإعدادات");

    const settings = await response.json();

    // تحديث صورة اللوجو في الصفحة
    const logoElement = document.getElementById("platformLogo");
    if (settings.platform_logo && logoElement) {
      logoElement.src = getCorrectImageUrl(settings.platform_logo);
    }
  } catch (err) {
    console.error("خطأ في تحميل الإعدادات:", err);
  }
}

// عرض المستخدمين
function renderUsers(users) {
  const tableBody = document.getElementById("users-table-body");
  if (!tableBody) return;
  
  tableBody.classList.remove("show");

  setTimeout(() => {
    tableBody.innerHTML = "";

    if (!users || users.length === 0) {
      tableBody.innerHTML =
        "<tr><td colspan='7' class='text-center'>لا يوجد بيانات</td></tr>";
    } else {
      users.forEach((user) => {
        const rowClass =
          user.status === "active"
            ? "table-success"
            : user.status === "suspended"
            ? "table-warning"
            : "table-danger";

        const statusBadge = `
          <span style="
            background-color: ${
              user.status === "active"
                ? "#E8F5E9"
                : user.status === "suspended"
                ? "#FFF8E1"
                : "#FFEBEE"
            };
            color: ${
              user.status === "active"
                ? "#2E7D32"
                : user.status === "suspended"
                ? "#F9A825"
                : "#C62828"
            };
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
          ">
            ${
              user.status === "active"
                ? "نشط"
                : user.status === "suspended"
                ? "موقوف"
                : "محظور"
            }
          </span>
        `;

        const row = document.createElement("tr");
        row.className = rowClass;

        // Use getCorrectImageUrl function to handle different path formats
        const profilePictureUrl = user.profile_picture
          ? getCorrectImageUrl(user.profile_picture)
          : `${BASE_URL}/../images/tree 1.png`;

        row.innerHTML = `
          <td class="text-center">${
            user.created_at ? new Date(user.created_at).toLocaleDateString('ar-SA') : "-"
          }</td>
          <td>
            <div class="d-flex justify-content-center text-right g-4">
              <div>
                <img src="${profilePictureUrl}"
                class="rounded-circle" width="40" height="40"
                onerror="this.onerror=null;this.src='${BASE_URL}/../images/tree 1.png';">
              </div>
              <div>
                <strong>${user.name || "-"}</strong><br>
                <small class="text-muted">${user.email || "-"}</small>
              </div>
            </div>
          </td>
          <td class="text-center">${user.phone || "-"}</td>
          <td class="text-center">${user.job || "-"}</td>
          <td class="text-center">
            ${
              user.family_trees && user.family_trees.length > 0
                ? user.family_trees[0].tree_name
                : "-"
            }
          </td>
          <td class="text-center">${statusBadge}</td>
          <td>
            <div class="dropdown text-center">
              <a href="#" class="text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-ellipsis-v fa-lg"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end text-end shadow rounded-3">
                <li><a class="dropdown-item" href="#" onclick="confirmStatusChange(${
                  user.id
                }, 'active')">تفعيل</a></li>
                <li><a class="dropdown-item" href="#" onclick="confirmStatusChange(${
                  user.id
                }, 'suspended')">إيقاف مؤقت</a></li>
                <li><a class="dropdown-item" href="#" onclick="confirmStatusChange(${
                  user.id
                }, 'banned')">حظر</a></li>
                <li><a class="dropdown-item text-danger" href="#" onclick="deleteUser(${
                  user.id
                })">حذف</a></li>
              </ul>
            </div>
          </td>`;
        tableBody.appendChild(row);
      });
    }

    tableBody.classList.add("show");
  }, 200);
}

// حذف المستخدم
async function deleteUser(userId) {
  if (!confirm("هل أنت متأكد أنك تريد حذف هذا المستخدم؟")) return;

  try {
    const response = await fetch(
      `${API_URL}/admin/users/${userId}`,
      {
        method: "DELETE",
        headers: {
          Accept: "application/json",
          Authorization: `Bearer ${localStorage.getItem("authToken")}`,
        },
      }
    );

    if (!response.ok) {
      if (response.status === 401 || response.status === 403) {
        localStorage.removeItem("authToken");
        localStorage.removeItem("user");
        window.location.href = "/login";
        return;
      }
      throw new Error("فشل في حذف المستخدم");
    }

    const data = await response.json();
    alert(data.message || "تم حذف المستخدم بنجاح");

    // Get current search value and refetch
    const currentSearch = searchInput?.value?.trim() || "";
    fetchUsers(currentSearch, currentPage);
  } catch (error) {
    console.error("Error:", error);
    alert("حدث خطأ أثناء حذف المستخدم");
  }
}

// تأكيد تغيير الحالة
function confirmStatusChange(userId, status) {
  const statusText = status === 'active' ? 'نشط' : status === 'suspended' ? 'موقوف' : 'محظور';
  const confirmChange = confirm(
    `هل أنت متأكد من تغيير حالة المستخدم إلى "${statusText}"؟`
  );
  if (confirmChange) {
    updateStatus(userId, status);
  }
}

// تحديث الحالة
async function updateStatus(userId, status) {
  try {
    const response = await fetch(
      `${API_URL}/admin/users/${userId}/status`,
      {
        method: "PATCH",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${localStorage.getItem("authToken")}`,
        },
        body: JSON.stringify({ status }),
      }
    );

    if (!response.ok) {
      if (response.status === 401 || response.status === 403) {
        localStorage.removeItem("authToken");
        localStorage.removeItem("user");
        window.location.href = "/login";
        return;
      }
      throw new Error("فشل في تحديث الحالة");
    }
    
    const data = await response.json();
    alert(data.message || "تم تحديث الحالة بنجاح");
    
    // Get current search value and refetch
    const currentSearch = searchInput?.value?.trim() || "";
    fetchUsers(currentSearch, currentPage);
  } catch (error) {
    console.error(error);
    alert("حدث خطأ أثناء تحديث الحالة");
  }
}

// تحديث معلومات الصفحات
function updatePaginationInfo(from, to, total) {
  const currentPageEl = document.getElementById("current-page");
  const totalPagesEl = document.getElementById("total-pages");
  const itemsInfoEl = document.getElementById("items-info");
  
  if (currentPageEl) currentPageEl.textContent = currentPage;
  if (totalPagesEl) totalPagesEl.textContent = totalPages;
  if (itemsInfoEl) itemsInfoEl.textContent = `عرض ${from}-${to} من ${total} مستخدم`;
}

// التنقل بين الصفحات
function nextPage() {
  if (currentPage < totalPages) {
    const currentSearch = searchInput?.value?.trim() || "";
    fetchUsers(currentSearch, currentPage + 1);
  }
}

function prevPage() {
  if (currentPage > 1) {
    const currentSearch = searchInput?.value?.trim() || "";
    fetchUsers(currentSearch, currentPage - 1);
  }
}

// ربط الأزرار
document.addEventListener("DOMContentLoaded", () => {
  checkAuth();
  fetchUsers();
  loadSettings();

  // Pagination buttons
  const nextBtn = document.getElementById("next-page");
  const prevBtn = document.getElementById("prev-page");
  
  if (nextBtn) nextBtn.addEventListener("click", nextPage);
  if (prevBtn) prevBtn.addEventListener("click", prevPage);

  // Sidebar toggle
  const sidebar = document.getElementById("sidebar");
  const toggler = document.querySelector(".navbar-toggler");
  const closeBtn = document.getElementById("close");

  toggler?.addEventListener("click", () => {
    sidebar?.classList.toggle("show");
  });

  closeBtn?.addEventListener("click", () => {
    sidebar?.classList.remove("show");
  });

  // تفعيل الـ active class للأصناف في الشريط الجانبي
  document.querySelectorAll(".sidebar li").forEach((li) => {
    li.addEventListener("click", () => {
      document
        .querySelectorAll(".sidebar li")
        .forEach((item) => item.classList.remove("active"));
      li.classList.add("active");
    });
  });

  // تسجيل الخروج
  const logoutLink = document.getElementById("logout-link");
  if (logoutLink) {
    logoutLink.addEventListener("click", async function (e) {
      e.preventDefault();

      const token = localStorage.getItem("authToken");

      if (!token) {
        window.location.href = "/login";
        return;
      }

      try {
        const response = await fetch(`${API_URL}/logout`, {
          method: "POST",
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });

        if (response.ok) {
          localStorage.removeItem("authToken");
          localStorage.removeItem("user");
          window.location.href = "/login";
        } else {
          alert("فشل تسجيل الخروج");
        }
      } catch (error) {
        alert("خطأ في الاتصال بالسيرفر");
      }
    });
  }
});

