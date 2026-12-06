const book_data = document.getElementById("books");
const book_array = JSON.parse(book_data.getAttribute("data-id"));
const cart_list = document.getElementById("cart-list");
const remove_all = document.getElementById("reset");
const submit = document.getElementById("submit");
const form = document.getElementById("submit-form");

const search_form = document.getElementById("search-form");
const search_clear = document.getElementById("search-clear");
const search_cart_data = document.getElementById("search-cart-data");
const cart_data = document.getElementById("cart-data");
let cart = JSON.parse(cart_data.getAttribute("data-id"));

const current_data = document.getElementById("search-current-data");
const current = JSON.parse(current_data.getAttribute("data-id"));

const max = document.getElementById("max").getAttribute("data-id");

function check_restricted(book) {
    if (book["Restricted"] === 1 || book["Available"] < 1) {
        return true;
    }
    for (let ii = 0; ii < current.length; ii++) {
        if (current[ii]["BookID"] === parseInt(book["BookID"])) {
            return true;
        }
    }
    return false;
}

function create_cart() {
    cart_list.innerHTML= "";
    for (let ii = 0; ii < cart.length; ii++) {
        const title = cart[ii]["Name"];
        const author = cart[ii]["Author"];
        const id = cart[ii]["BookID"];
        cart_list.insertAdjacentHTML("beforeend", `<div class="cart-item">
                    <li>
                        <p>${title} by ${author}</p>
                    </li>
                    <button id="remove-${ii}" name="remove" value="${id}" formnovalidate>X</button> 
                </div>`);

        const button = document.getElementById("remove-" + ii);
        button.addEventListener("click", () => {
            cart.splice(ii, 1);
            if (cart.length === max - 1) {
                let cart_ids = [];
                for (let jj = 0; jj < cart.length; jj++) {
                    cart_ids.push(parseInt(cart[jj]["BookID"]));
                }

                for (let jj = 0; jj < book_array.length; jj++) {
                    const button = document.getElementById("add-" + book_array[jj]["BookID"]);
                    if (!cart_ids.includes(book_array[jj]["BookID"]) && !(check_restricted(book_array[jj]))) {
                        button.disabled = false;
                    }
                }  
            }
            create_cart();
            const add_button = document.getElementById("add-" + button.value);
            add_button.disabled = false;
            if (cart.length === 0) {
                submit.disabled = true;
            }
        });
    }
}

function add_to_cart(book) {
    cart.push(book);
    create_cart()
    if (cart.length >= max) {
        for (let ii = 0; ii < book_array.length; ii++) {
            const button = document.getElementById("add-" + book_array[ii]["BookID"]);
            button.disabled = true;
        }  
    }
}

for (let ii = 0; ii < book_array.length; ii++) {
    const button = document.getElementById("add-" + book_array[ii]["BookID"]);
    if (button !== null) {
        button.addEventListener("click", () => {
            console.log("button pressed");
            if (cart.length < max) {
                button.disabled = true;
                add_to_cart(book_array[ii]);
            }
            submit.disabled = false;
        })
    }
}

remove_all.addEventListener("click", () => {
    cart = [];
    cart_list.innerHTML = "";
    submit.disabled = true;
    for (let ii = 0; ii < book_array.length; ii++) {
        const button = document.getElementById("add-" + book_array[ii]["BookID"]);
        if (!check_restricted(book_array[ii])) {
            button.disabled = false;
        }


    }  
});

form.addEventListener("submit", () => {
    const jsonCart = JSON.stringify(cart);
    cart_data.value = jsonCart;
});

search_form.addEventListener("submit", () => {
    const jsonCart = JSON.stringify(cart);
    search_cart_data.value = jsonCart;
});

search_clear.addEventListener("click", () => {
    document.getElementById("search-title").value = "";
    document.getElementById("search-author").value = "";
    document.getElementById("search-genre").value = "";
    document.getElementById("none").selected = true;
});

document.addEventListener("DOMContentLoaded", () => {
  create_cart();
});