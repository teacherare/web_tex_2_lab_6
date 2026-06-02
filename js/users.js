// TELEFON RAQAMI VA TELEFON RAQAMINI TASDIQLASH DARCHALARINING BIR XILLIGINI TEKSHIRISH
const t_t1 = document.getElementById('t_t1');
const t_t2 = document.getElementById('t_t2');
const t_btn = document.getElementById('t_btn');
const t_xabar = document.getElementById('t_xabar');
if (t_t1 && t_t2 && t_btn && t_xabar) {
    t_t2.addEventListener("input", function () {
        let p1 = t_t1.value;
        let p2 = t_t2.value;
        if (p2 === "") {
            t_xabar.textContent = "";
        }
        else if (p1 === p2) {
            t_xabar.style.color = "green";
            t_xabar.textContent = "Telefon raqamlar bir xil!";
            t_btn.disabled = false;
            t_btn.style.cursor = "pointer";
        } else {
            t_xabar.style.color = "red";
            t_xabar.textContent = "Telefon raqamlar bir xil emas!";
            t_btn.disabled = true;
            t_btn.style.cursor = "default";
        }
    });
}

// t_t2 DARCHASIDA NUSXALANGAN MA’LUMOTNI TASHLASH VA MA’LUMOTNI SUDRAB OLIB KELIB TASHLASH HOLATLARINI BLOKLASH 
if (t_t2) {
    // nusxalangan ma'lumotni qo'yishni bloklash
    t_t2.addEventListener("paste", e => e.preventDefault());
    //sudrab olib kelib qo'yishni bloklash
    t_t2.addEventListener("drop", e => e.preventDefault());
}

// MATN NUSXALASH TUGMASINI YARATISH
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("c_btn")) {
        const c_ota = e.target.closest(".d-flex");
        const c_text = c_ota.querySelector("span").textContent;
        navigator.clipboard.writeText(c_text);
        alert("Matn nusxalandi");
    }
});
