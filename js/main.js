const natija = document.getElementById("natija");
const tartib = document.getElementById("a");
const ism = document.getElementById("b");
let a = "";
let b = "";
async function yuklaBuyurtma(bet = 1) {
  try {
    const javob = await fetch("pagination1.php?bet=" + bet + "&a=" + a + "&b=" + b, {
      method: "GET",
      cache: "no-store"
    });
    if (!javob.ok) {
      throw new Error("Javobni olishda xatolik bo'ldi: " + javob.status);
    }
    const data = await javob.text();
    natija.innerHTML = data;
  } catch (error) {
    console.error("Xatolik:", error);
    natija.innerHTML = "Ma'lumot yuklashda xatolik yuz berdi";
  }
}
if (natija) { yuklaBuyurtma(); }

document.addEventListener("click", function (e) {
  if (e.target.classList.contains("page-link")) {
    e.preventDefault();
    const bet = e.target.getAttribute("href");
    yuklaBuyurtma(bet);
  }
}
);
if (tartib) {
  tartib.addEventListener("input", function () {
    a = tartib.value;
    yuklaBuyurtma(1);
  })
}

if (ism) {
  ism.addEventListener("input", function () {
    b = ism.value.trim();
    yuklaBuyurtma(1);
  })
}



// Buyurtma holatini boshqarish

document.addEventListener("change", function (e) {
  if (e.target.classList.contains("holat-tanla")) {
    const htd = e.target;
    const bId = htd.getAttribute("data-id");
    const yHolat = htd.value;
    uzgarHolat(bId, yHolat);
  }
});

async function uzgarHolat(bId, yHolat) {
  try {
    const hData = new FormData();
    hData.append("id", bId);
    hData.append("holat", yHolat);
    const javob1 = await fetch("holat.php", {
      method: "POST",
      body: hData
    });
    if (!javob1.ok) {
      throw new Error("Holatni o'zgartirishda xatolik bo'ldi: " + javob1.xabar);
    }
    const data1 = await javob1.json();
    if (data1.success) {
      const hDiv = document.getElementById("holat-" + bId);
      const hSelect = document.querySelector('[data-id="' + bId + '"]');
      if (yHolat == 1) {
        hDiv.className = "p-1 text-bg-danger";
        hDiv.innerHTML = 'Rad etildi';
        hSelect.children[2].disabled = true;
      }
      else if (yHolat == 2) {
        hDiv.className = "p-1 text-bg-info";
        hDiv.innerHTML = 'Qabul qilindi';
        hSelect.children[1].disabled = true;
        hSelect.children[3].disabled = false;
      }
      else if (yHolat == 3) {
        hDiv.className = "p-1 text-bg-primary";
        hDiv.innerHTML = 'Yetkazilmoqda';
        hSelect.children[2].disabled = true;
        hSelect.children[4].disabled = false;
      }
      else {
        hDiv.class = "";
        hDiv.className = "p-1 text-bg-success";
        hDiv.innerHTML = 'Tugallandi';
        hSelect.children[3].disabled = true;
        hSelect.children[4].disabled = true;
      }
    }
  } catch (error) {
    console.log("Xatolik:", error);
    natija.innerHTML = "Holatni o'zgartirishda xatolik yuz berdi";
  }
}


// Like bosish
document.addEventListener("click", function (e) {
  const lS = e.target.closest(".like-soha");
  if (!lS) return;
  const likeBtn = lS.querySelector(".like_btn");
  const likeSon = lS.querySelector(".like_son");
  const l_src = likeBtn.getAttribute("src");
  const tId = likeBtn.getAttribute("data-id");
  uzgarLike(tId, l_src, likeBtn, likeSon);
}
)
async function uzgarLike(tId, l_src, like, likeSon) {
  try {
    // tort id raqami hamda joriy like rasmini faylini forma ma'lumotlari shaklida uzatish
    const lData = new FormData();
    lData.append("t_id", tId);
    lData.append("l_fayl", l_src);
    const javob2 = await fetch("like.php", {
      method: "POST",
      body: lData
    });
    if (!javob2.ok) {
      throw new Error("Like holatini o'zgartirishda xatolik: " + javob2.xabar);
    }

    const data2 = await javob2.json();
    if (!data2.success) {
      alert(data2.xabar);
      return;
    }
    if (l_src == 'rasmlar/like-fill.svg') {
      like.src = "rasmlar/like.svg";
      let a = parseInt(likeSon.textContent) - 1;
      likeSon.textContent = a.toString();
    }
    else {
      like.src = "rasmlar/like-fill.svg";
      let a = parseInt(likeSon.textContent) + 1;
      likeSon.textContent = a.toString();
    }
  } catch (error) {
    console.log("Xatolik:", error);
    console.log("Like holatini o'zgartirishda xatolik!");
  }
}


// Savatchaga qo'shish

document.addEventListener("click", function (e) {
  const sQ = e.target.closest(".xarid");
  if (!sQ) return;
  const tId = sQ.getAttribute("tort-id");
  savatcha(tId, sQ);
}
)
async function savatcha(tId, sQ) {
  try {
    // tort id raqami forma ma'lumotlari shakliga o'tkazilmoqda
    const sData = new FormData();
    sData.append("t_id", tId);
    const javob3 = await fetch("savatcha.php", {
      method: "POST",
      body: sData
    });
    if (!javob3.ok) {
      throw new Error("Savatchaga qo`shishda xatolik: " + javob3.xabar);
    }
    const data3 = await javob3.json();
    if (!data3.success) {
      alert(data3.xabar);
      return;
    }
    const sSon = document.querySelector(".s-son");
    let a = parseInt(sSon.textContent) + 1;
    sSon.textContent = a.toString();
    sQ.textContent = "Savatchaga qo`shilgan";
    sQ.disabled = "true";

  } catch (error) {
    console.log("Xatolik:", error);
  }
}

const sModal = document.getElementById("savatchaModal");

if (sModal) {
  sModal.addEventListener("show.bs.modal", async function () {
    const response = await fetch("savatcha_ruyxat.php");
    const html = await response.text();
    if (html != "null") {
      document.getElementById("sRuyxat").innerHTML = html;
    }

  });
}




// savatchadan o'chirish
sR = document.getElementById("sRuyxat");
if (sR) {
  sR.addEventListener("click", async function (e) {
    if (!e.target.classList.contains("delete")) return;

    const delBtn = e.target;
    const tortId = delBtn.dataset.tortId;

    const dData = new FormData();
    dData.append("tort_id", tortId);

    const javob4 = await fetch("savatcha_del.php", {
      method: "POST",
      body: dData
    });

    const data4 = await javob4.json();

    if (data4.success) {
      // 1. Modal ichidan qatorni o'chirish
      const item = delBtn.closest(".savatcha-item");
      const hr = item.nextElementSibling;

      item.remove();

      if (hr) {
        hr.remove();
      }
      if (data4.sSatr == 0) {
        document.getElementById("sBtn").remove();
        sR.textContent = "Savatchadagi barcha tortlar savatchadan o'chirildi!";
      }


      // 2. Sahifadagi "Savatchaga qo'shilgan" tugmasini qayta faollashtirish
      const addBtn = document.querySelector(`.xarid[tort-id="${tortId}"]`);

      if (addBtn) {
        addBtn.disabled = false;
        addBtn.textContent = "Savatchaga qo'shish";
      }

      // 3. Savatcha sonini kamaytirish
      const badge = document.querySelector(".s-son");

      if (badge) {
        let son = parseInt(badge.textContent) || 0;
        son = son > 0 ? son - 1 : 0;
        badge.textContent = son;
      }
    } else {
      alert(data4.message);
    }
  });
}
