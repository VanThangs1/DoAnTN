const $ = document.querySelector.bind(document);
const $$ = document.querySelectorAll.bind(document);
var open = false;


const chatIcon = document.getElementById("chatIcon");
const chatBox = document.getElementById("chatBox");
const messages = document.getElementById("messages");
const input = document.getElementById("inputMsg");
const sendBtn = document.getElementById("sendBtn");

// ============================
// 1. MỞ / ĐÓNG CHATBOX
// ============================
chatIcon.addEventListener("click", () => {
    chatBox.style.display = chatBox.style.display === "none" ? "block" : "none";
});

// ============================
// 2. MARKDOWN FORMAT
// ============================
function markdownToHtml(text) {
    if (!text) return "";
    
    // 1. Ngắt dòng (newline) thành <br>
    // Phải chạy trước các regex khác
    let html = text.replace(/\n/g, '<br>');

    // 2. Code Block (```...```) - Cần loại bỏ <br> trong block code
    // [\s\S]*? phù hợp với bất kỳ ký tự nào, bao gồm cả xuống dòng.
    html = html.replace(/<br>\s*```([\s\S]*?)```/g, function(match, code) {
        // Loại bỏ các thẻ <br> đã thêm trong code block
        const cleanCode = code.replace(/<br>/g, '\n');
        return `<pre><code>${cleanCode.trim()}</code></pre>`;
    });
    
    // 3. Inline Code (`...`)
    html = html.replace(/`([^`]+)`/g, '<code>$1</code>');

    // 4. In đậm (**...** hoặc *...* nếu mô hình dùng)
    html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    
    // 5. In nghiêng (*...* hoặc _..._)
    html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
    
    // 6. Danh sách không thứ tự (* Item) - Chạy sau khi xử lý <br>
    // Đây là logic phức tạp hơn và thường yêu cầu thư viện (nhưng đây là phiên bản regex cơ bản)
    // Giả định Gemini trả về * Item\n* Item, đã được xử lý thành * Item<br>* Item
    html = html.replace(/<br>\s*([*-]\s*.*)/g, '<br>$1'); // Dọn dẹp <br> thừa trước dấu đầu dòng
    html = html.replace(/([*-]\s*.*)<br>/g, '<li>$1</li>');
    
    // Bao bọc các <li> bằng <ul>
    if (html.includes('<li>')) {
        html = '<ul>' + html + '</ul>';
        // Xóa các <ul> hoặc <li> không hợp lệ xung quanh
        html = html.replace(/<\/li><ul>/g, '</li>').replace(/<\/ul><li>/g, '</li>');
    }
    
    return html;
}

function escapeHtml(text) {
    if (text === null || text === undefined) return "";
    
    // Đảm bảo đầu vào là string
    const str = String(text); 
    
    return str
        .replace(/&/g, "&amp;")  // Luôn escape & đầu tiên
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

}

// ============================
// 3. THÊM TIN NHẮN
// ============================
function addMsg(text, sender, isHtml = false) {
    // 1. Tạo phần tử
    const div = document.createElement("div");
    div.className = "msg " + sender;

    // 2. Xử lý và chèn nội dung
    if (isHtml) {
        // Nội dung đã được xử lý (ví dụ: đã chạy qua markdownToHtml), chèn trực tiếp.
        div.innerHTML = text; 
    } else {
        // Nội dung thuần túy, phải được escape trước khi chèn vào DOM.
        // Đây là quy tắc an toàn cơ bản cho mọi dữ liệu do người dùng nhập.
        div.innerHTML = escapeHtml(text);
    }

    // 3. Thêm vào DOM
    const messagesContainer = document.getElementById("messages"); // Thay đổi 'messages' thành ID container thực tế của bạn
    
    if (messagesContainer) {
        messagesContainer.appendChild(div);
        
        // Tự động cuộn xuống cuối cùng
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    } else {
        console.error("Lỗi: Không tìm thấy phần tử 'messages' để thêm tin nhắn.");
    }
}

// ============================
// 4. TẢI FILE JSON SẢN PHẨM TỪ LARAVEL
// ============================
let PRODUCTS = [];

async function loadProducts() {
    try {
        const res = await fetch("/data/products.json"); // file trong public/data/
        PRODUCTS = await res.json();
        console.log("Đã load sản phẩm:", PRODUCTS);
    } catch (err) {
        console.error("Lỗi load products.json:", err);
    }
}
loadProducts();

// ============================
// 5. TÌM SẢN PHẨM TRONG JSON
// ============================
function searchProducts(text) {
    const q = text.toLowerCase();

    return PRODUCTS.filter(p =>
        (p.name && p.name.toLowerCase().includes(q)) ||
        (p.description && p.description.toLowerCase().includes(q)) ||
        (p.category && p.category.toLowerCase().includes(q))
    );
}

// ============================
// 6. GỌI GEMINI API
// ============================
let conversationHistory = [];

async function fetchProductsData() {
    const url = "http://127.0.0.1:8000/data/products.json";
    try {
        const res = await fetch(url);
        if (!res.ok) {
            // Ném lỗi nếu phản hồi không thành công (ví dụ: 404, 500)
            throw new Error(`Lỗi HTTP: ${res.status}`);
        }
        const data = await res.json();
        // Giả sử data là một mảng các đối tượng sản phẩm
        return data; 
    } catch (error) {
        console.error("❌ Lỗi khi tải dữ liệu sản phẩm từ JSON:", error);
        // Trả về mảng rỗng để tránh lỗi nếu không tải được
        return []; 
    }
}

// Đổi tên từ callGemini thành callGeminiWithContext để làm rõ vai trò
async function callGeminiWithContext(userQuestion, productJson) {
    // Vui lòng không công khai apiKey, đây chỉ là ví dụ:
    const apiKey = "AIzaSyCzix1j1oPavsxeV-K5DSvVQLWVN8Eset0"; 
    
    // --- BƯỚC 1: Xây dựng Prompt có chứa dữ liệu JSON ---
    const productContext = JSON.stringify(productJson, null, 2);

    const systemInstruction = `
        Bạn là một trợ lý bán hàng chuyên nghiệp. Nhiệm vụ của bạn là trả lời các câu hỏi
        của người dùng và tư vấn cho họ tìm sản phẩm đúng nhu cầu. Bạn **PHẢI** sử dụng danh sách sản phẩm sau (ở định dạng JSON) để trả lời 
        các truy vấn liên quan đến sản phẩm mà khách hàng cần (nếu có link ảnh cho vào thẻ img).Mỗi sản phẩm sẽ có link theo cấu trúc http://localhost:8000/product/slug đặt trong thẻ <a href='http://localhost:8000/product/slug' target='_blank'>Xem sản phẩm</a>  để khách hàng ấn vào. Có thể lấy thông tin thêm về chiếc giày đó bên ngoài (nếu có)
        Nếu bạn tìm thấy sản phẩm, hãy liệt kê chúng một cách rõ ràng bằng Markdown.
        Nếu câu hỏi không liên quan đến sản phẩm, hãy trả lời chung chung và thân thiện.
        
        --- DỮ LIỆU SẢN PHẨM ---
        ${productContext}
        --- HẾT DỮ LIỆU ---
    `;
    
    // Tạo mảng contents mới cho API Call
    const contents = [];
    
    // Thêm System Instruction dưới dạng tin nhắn đầu tiên (role: user) để cung cấp ngữ cảnh
    contents.push({
        role: "user",
        parts: [{ text: systemInstruction }]
    });

    // Thêm câu hỏi hiện tại của người dùng
    contents.push({
        role: "user",
        parts: [{ text: userQuestion }]
    });

    const body = { 
        contents: contents,
    };

    // --- BƯỚC 2: Gọi API Gemini ---
    const res = await fetch(
        `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${apiKey}`,
        {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(body)
        }
    );

    const result = await res.json();

    if (result.error) {
        console.error(result.error);
        throw new Error(result.error.message);
    }

    const reply =
        result.candidates?.[0]?.content?.parts?.[0]?.text ||
        "Không có phản hồi từ AI.";

    // Lưu ý: Nếu muốn duy trì lịch sử hội thoại, bạn cần thêm logic cập nhật 
    // `conversationHistory` ở đây (nhưng sẽ phức tạp hơn do đã nhúng System Instruction).
    
    return reply;
}

// ============================
// 7. GỬI TIN & TRẢ LỜI
// ============================
sendBtn.addEventListener("click", async () => {
    const text = input.value.trim();
    if (!text) return;

    addMsg(text, "user");
    input.value = "";

    // Hiệu ứng "đang trả lời…"
    const typing = document.createElement("div");
    typing.className = "msg bot";
    typing.textContent = "Đang trả lời...";
    messages.appendChild(typing);

    // --- BƯỚC 1: Lấy dữ liệu sản phẩm từ link JSON ---
    const productsData = await fetchProductsData();
    
    if (productsData.length === 0) {
        // Có thể thông báo cho người dùng hoặc chỉ gọi Gemini không có ngữ cảnh
        // Tạm thời chỉ hiển thị lỗi trong console và tiếp tục với mảng rỗng
        console.warn("Không thể tải hoặc dữ liệu sản phẩm rỗng. Tiếp tục hỏi Gemini không có ngữ cảnh JSON.");
    }
    
    // ----- 🤖 BƯỚC 2: GỌI AI VỚI DỮ LIỆU JSON ĐƯỢC NHÚNG VÀO PROMPT -----
    try {
        // Truyền cả câu hỏi (text) và dữ liệu sản phẩm (productsData)
        const reply = await callGeminiWithContext(text, productsData);
        typing.remove();
        addMsg(markdownToHtml(reply), "bot", true); 
    } catch (err) {
        typing.remove();
        console.error("Lỗi khi gọi API Gemini:", err);
        addMsg("❌ Lỗi kết nối API hoặc xử lý dữ liệu!", "bot");
    }
});

// Enter để gửi
input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
        sendBtn.click();
        e.preventDefault();
    }
});


$('.card-cate-body-item').addEventListener('click',function () {
    open = !open;
    const len = $$('.card-cate-body .cate-item').length;
    if(open) {
        $('.card-cate-body').style.height = len * 40 + 'px';
        $('.card-cate-body-item').style.transform = 'rotate(180deg)';
    }else {
        $('.card-cate-body').style.height = len >= 3 ? 120 + 'px' : len * 40 + 'px';
        $('.card-cate-body-item').style.transform = 'rotate(0deg)';
    }
    
});

document.onreadystatechange = function () {
    if (document.readyState === "complete") {
        // Trang web đã tải hoàn toàn, ẩn phần loading
        $('.load-modal').style.display = "none";
    }
};

function updateLoadingProgress(percentage) {
    // Cập nhật tiến trình loading
    const progressBar = $('.loaded');
    progressBar.style.width = percentage + "%";
}

let currentProgress = 0;
const progressInterval = setInterval(() => {
    if(currentProgress < 95) currentProgress +=5;
    updateLoadingProgress(currentProgress);

    if (currentProgress >= 100) {
        // Đạt đến 100%, dừng mô phỏng và ẩn phần loading
        clearInterval(progressInterval);
        $('.load-modal').style.display = "none";
    }
}, 500);

const open_href = function (href) {
    window.location.replace(href.toString());
}



const handleLogOutBtn = () => {
    
    if(!$('.logOutBtn_Active')) {
        
        $('.logOutBtn').classList.add('logOutBtn_Active');
        const down = setInterval(function () {
            
            $('.logOutBtn_Active').classList.remove('logOutBtn_Active')
            clearInterval(down);
    }, 3000); 
    }
    else  $('.logOutBtn_Active').classList.remove('logOutBtn_Active');
}

document.addEventListener('DOMContentLoaded', function() {
  const userBtns = document.querySelectorAll('.userBtn');
  userBtns.forEach(btn => {
    btn.addEventListener('click', handleLogOutBtn);
  });
});

function closeBtnSuccess() {
    console.log("Hello")
    $('.success_add').classList.add('success_close');
}


$('.closeAdd').addEventListener('click',closeBtnSuccess);


function closeBtnError() {
    console.log("Hello")
    $('.error_add').classList.add('error_close');
}


$('.closeAdd1').addEventListener('click',closeBtnError);


