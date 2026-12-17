document.addEventListener("DOMContentLoaded", function () {
  const menuButton = document.getElementById("menuButton");
  const siteNav = document.getElementById("siteNav");

  if (menuButton && siteNav) {
    menuButton.addEventListener("click", function () {
      const menuAcik = siteNav.classList.toggle("is-open");
      menuButton.setAttribute("aria-expanded", menuAcik);
    });
  }

  const cartCountElement = document.getElementById("cartCount");
  const addToCartButtons = document.querySelectorAll(".add-to-cart");
  let cartCount = Number(cartCountElement?.textContent) || 0;

  addToCartButtons.forEach(function (button) {
    button.addEventListener("click", function () {
         cartCount++;
          if (cartCountElement) {
            cartCountElement.textContent=cartCount;}

    });
  
     
});

  const categoryLinks = document.querySelectorAll(
    ".category-nav [data-filter]"
  );
  const productCards = document.querySelectorAll(".product-card[data-category]");
  productCards.forEach(function (card) {
  card.hidden = card.dataset.featured !== "true";
});

  categoryLinks.forEach(function (link) {
    link.addEventListener("click", function () {
      productCards.forEach(function (card) {
       card.hidden = card.dataset.category !== link.dataset.filter || card.dataset.featured === "true";
      });
    });
  });

  const themeButton = document.getElementById("themeToggle");
  const themeStyle = document.createElement("style");

  themeStyle.textContent = `
    body.dark-theme {
      --cream: #292522;
      --beige: #3b3430;
      --rose: #4a3b3e;
      --rose-dark: #73545b;
      --ink: #f5eee8;
      --white: #211e1c;
      --line: #514743;
    }body.dark-theme #koleksiyon h2,
body.dark-theme #iletisim h2,
body.dark-theme #iletisim p,
body.dark-theme #iletisim address {
  color: #211e1c !important;
}
  `;

  document.head.appendChild(themeStyle);

  if (themeButton) {
    themeButton.addEventListener("click", function () {
      document.body.classList.toggle("dark-theme");
    });
  }

  const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.noValidate = true;

    contactForm.addEventListener("submit", function (event) {
        contactForm.querySelectorAll(".form-error").forEach(function (el) {
            el.remove();
        });

        const fields = contactForm.querySelectorAll(
            "#name, #email, #message"
        );

        let firstError = null;

        fields.forEach(function (field) {
            let message = "";

            if (field.value.trim() === "") {
                message = "Bu alanı doldurunuz.";
            } else if (field.id === "email" && field.validity.typeMismatch) {
                message = "Geçerli bir e-posta adresi yazınız.";
            }

            if (message) {
                const error = document.createElement("p");
                error.className = "form-error";
                error.style.color = "red";
                error.textContent = message;
                error.setAttribute("role", "alert");
let wrapper = field.parentElement; 
if (!wrapper.classList.contains("form-field-wrap")) {
    wrapper = document.createElement("div");
    wrapper.className = "form-field-wrap";
    wrapper.style.minWidth = "0";

    if (field.id === "message") {
        wrapper.style.gridColumn = "1 / -1";
    }

    field.before(wrapper);
    wrapper.appendChild(field);
}

wrapper.appendChild(error);

                if (!firstError) firstError = field;
            }
        });

        if (firstError) {
            event.preventDefault();
            firstError.focus();
        }
    });
}
});
