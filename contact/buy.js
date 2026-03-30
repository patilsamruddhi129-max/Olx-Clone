let currProduct_am = JSON.parse(localStorage.getItem("currentProductDetails_SellBuyer")) || {};
let currentLogedInUserId_SellBuyer = localStorage.getItem("currentLogedInUserId_SellBuyer") || null

console.log(currProduct_am);
let detailPage_img = document.getElementById("detailPage_img")
detailPage_img.src = currProduct_am.image

let detailpage_condition = document.getElementById("detailpage_condition")
detailpage_condition.innerText = currProduct_am.condition

let detailpage_title = document.getElementById("detailpage_title")
detailpage_title.innerText = currProduct_am.title

let detailpage_price = document.getElementById("detailpage_price")
detailpage_price.innerText = "₹. " +  currProduct_am.price


let seller_name = document.getElementById("seller_name")
let seller_email = document.getElementById("seller_email")
let seller_phone = document.getElementById("seller_phone")
if(currProduct_am.sellerId==0){
    seller_name.innerText = `Name:- SellBuyer Team`
    seller_email.innerText = `Email:- admin@sellbuyer.com`
    seller_phone.innerText = `Phone Number:- 777-4158-578`
}else{
    fetch(`https://63f71d1fe8a73b486af0e017.mockapi.io/users/${currProduct_am.sellerId}`)
    .then(res => res.json())
    .then(data => {
        console.log(data);
        seller_name.innerText = `Name:- ${data.name}`
        seller_email.innerText = `Email:- ${data.email}`
        seller_phone.innerText = `Phone Number:- ${data.phoneNumber}`
    }).catch(err => {
        alert("Something went wrong", err)
    })
}







let details_id = document.getElementById("aman_product_id")
details_id.innerText = currProduct_am.id

let details_condition = document.getElementById("aman_product_condition")
details_condition.innerText = currProduct_am.condition

let details_brand = document.getElementById("aman_product_BrandName")

details_brand.innerText = currProduct_am.brand;


let details_category = document.getElementById("aman_product_type")
details_category.innerText = currProduct_am.category;

let details_desc = document.getElementById("aman_product_details");

details_desc.innerText = currProduct_am.description




let SS_navbar_search = document.querySelector(".SS-navbar-search > input")
// console.log("searchbar==>",SS_navbar_search);

SS_navbar_search.addEventListener("input",(e)=>{
  location.href = "product.html"
  
})
