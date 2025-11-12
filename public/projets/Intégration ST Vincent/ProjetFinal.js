// var div11 = document.querySelector(".p_page3");
// var display11= 0 
// div11.style.display= "none"

// function toggle() 
// {
//     if (display11 == 1)
//     {
//         div11.style.display = "none"
//         display11 = 0
//     }
//     else{
//         div11.style.display = "block"
//         display11 = 1 
//     }
// }
// var btn2 = document.querySelector('.question2');


function changeImage() {
    let displayImage = document.getElementById('image1')
    if (displayImage.src.match('images/image1.png')) {
        displayImage.src = 'images/image2.png'
    } else {
        displayImage.src = 'images/image1.png'
    }
}


var div1 = document.getElementById("div1")
var display1 = 0
div1.style.display = "none"

var div2 = document.getElementById("div2")
var display2 = 0
div2.style.display = "none"

var div3 = document.getElementById("div3")
var display3 = 0
div3.style.display = "none"

var div4 = document.getElementById("div4")
var display4 = 0
div4.style.display = "none"

var div5 = document.getElementById("div5")
var display5 = 0
div5.style.display = "none"

var div6 = document.getElementById("div6")
var display6 = 0
div6.style.display = "none"

var div7 = document.getElementById("div7")
var display7 = 0
div7.style.display = "none"

var div8 = document.getElementById("div8")
var display8 = 0
div8.style.display = "none"

var div9 = document.getElementById("div9")
var display9 = 0
div9.style.display = "none"

var div10 = document.getElementById("div10")
var display10 = 0
div10.style.display = "none"



function hideshow1() {
    if (display1 == 1) {
        div1.style.display = "none"
        display1 = 0
    }
    else {
        div1.style.display = "block"
        display1 = 1
    }
}

function hideshow2() {
    if (display2 == 1) {
        div2.style.display = "none"
        display2 = 0
    }
    else {
        div2.style.display = "block"
        display2 = 1
    }
}

function hideshow3() {
    if (display3 == 1) {
        div3.style.display = "none"
        display3 = 0
    }
    else {
        div3.style.display = "block"
        display3 = 1
    }
}

function hideshow4() {
    if (display4 == 1) {
        div4.style.display = "none"
        display4 = 0
    }
    else {
        div4.style.display = "block"
        display4 = 1
    }
}

function hideshow5() {
    if (display5 == 1) {
        div5.style.display = "none"
        display5 = 0
    }
    else {
        div5.style.display = "block"
        display5 = 1
    }
}

function hideshow6() {
    if (display6 == 1) {
        div6.style.display = "none"
        display6 = 0
    }
    else {
        div6.style.display = "block"
        display6 = 1
    }
}
function hideshow7() {
    if (display7 == 1) {
        div7.style.display = "none"
        display7 = 0
    }
    else {
        div7.style.display = "block"
        display7 = 1
    }
}
function hideshow8() {
    if (display8 == 1) {
        div8.style.display = "none"
        display8 = 0
    }
    else {
        div8.style.display = "block"
        display8 = 1
    }
}
function hideshow9() {
    if (display9 == 1) {
        div9.style.display = "none"
        display9 = 0
    }
    else {
        div9.style.display = "block"
        display9 = 1
    }
}
function hideshow10() {
    if (display10 == 1) {
        div10.style.display = "none"
        display10 = 0
    }
    else {
        div10.style.display = "block"
        display10 = 1
    }
}

/* ------------TOGGLE STYLE------------ */

let elements = document.querySelectorAll(".button");

for (element of elements) {
    element.addEventListener("click", function () {
        if (!this.dataset.clicked) {
            this.setAttribute("data-clicked", "true");
            this.style.backgroundColor = "#fff";
            this.style.color = "#000";
        } else {
            this.removeAttribute("data-clicked");
            this.removeAttribute("style");
        }
    });
}

/* ------------TOGGLE FONT STYLE------------ */

// let btn = document.querySelector('.button');
// let display_btn = 0

// btn.addEventListener("click", () => {
//     if (display_btn = 1)
//     {
//         btn.style.border = "none"
//         display_btn = 0
//     }
//     else
//     {
//         btn.style.border = "#e4ebfd 1px solid"
//         display_btn = 1
//     }
// })









// var div1 = document.getElementById("div1")
// var display1 = 0
// div1.style.display = "none"


// function hideshow1()
// {
//     if (display1 == 1)
//     {
//         div1.style.display = "none"
//         display1 = 0
//     }
//     else{
//         div1.style.display = "block"
//         display1 = 1 
//     }
// }

// function change()
// {
//     if (display1 == 1)
//         {
//             div1.style.display = "none"
//             display1 = 0
//         }
//         else{
//             div1.style.display = "block"
//             display1 = 1 
//         }
// }












/* ------------CHANGE ICON------------ */
var icon1 = 0

var icon2 = 0

var icon3 = 0

var icon4 = 0

var icon5 = 0

var icon6 = 0

var icon7 = 0

var icon8 = 0

var icon9 = 0

var icon10 = 0

function ChangeImage() {
    if (icon1 == 0) {
        var img = document.getElementById("image1")
        img.src = 'images/image2.png'
        icon1 = 1
    }
    else {
        var img = document.getElementById("image1")
        img.src = 'images/image1.png'
        icon1 = 0
    }
}

function changeImage2() {
    if (icon2 == 0) {
        var img = document.getElementById("image2")
        img.src = 'images/image2.png'
        icon2 = 1
    }
    else {
        var img = document.getElementById("image2")
        img.src = 'images/image1.png'
        icon2 = 0
    }
}

function changeImage3() {
    if (icon3 == 0) {
        var img = document.getElementById("image3")
        img.src = 'images/image2.png'
        icon3 = 1
    }
    else {
        var img = document.getElementById("image3")
        img.src = 'images/image1.png'
        icon3 = 0
    }
}

function changeImage4() {
    if (icon4 == 0) {
        var img = document.getElementById("image4")
        img.src = 'images/image2.png'
        icon4 = 1
    }
    else {
        var img = document.getElementById("image4")
        img.src = 'images/image1.png'
        icon4 = 0
    }
}

function changeImage5() {
    if (icon5 == 0) {
        var img = document.getElementById("image5")
        img.src = 'images/image2.png'
        icon5 = 1
    }
    else {
        var img = document.getElementById("image5")
        img.src = 'images/image1.png'
        icon5 = 0
    }
}

function changeImage6() {
    if (icon6 == 0) {
        var img = document.getElementById("image6")
        img.src = 'images/image2.png'
        icon6 = 1
    }
    else {
        var img = document.getElementById("image6")
        img.src = 'images/image1.png'
        icon6 = 0
    }
}

function changeImage7() {
    if (icon7 == 0) {
        var img = document.getElementById("image7")
        img.src = 'images/image2.png'
        icon7 = 1
    }
    else {
        var img = document.getElementById("image7")
        img.src = 'images/image1.png'
        icon7 = 0
    }
}

function changeImage8() {
    if (icon8 == 0) {
        var img = document.getElementById("image8")
        img.src = 'images/image2.png'
        icon8 = 1
    }
    else {
        var img = document.getElementById("image8")
        img.src = 'images/image1.png'
        icon8 = 0
    }
}

function changeImage9() {
    if (icon9 == 0) {
        var img = document.getElementById("image9")
        img.src = 'images/image2.png'
        icon9 = 1
    }
    else {
        var img = document.getElementById("image9")
        img.src = 'images/image1.png'
        icon9 = 0
    }
}

function changeImage10() {
    if (icon10 == 0) {
        var img = document.getElementById("image10")
        img.src = 'images/image2.png'
        icon10 = 1
    }
    else {
        var img = document.getElementById("image10")
        img.src = 'images/image1.png'
        icon10 = 0
    }
}

var div11 = document.querySelector("p_page3")
var display11 = 0
div11.style.display = "none"



function hideshow11() {
    if (display11 == 1) {
        div11.style.display = "none"
        display11 = 0
    }
    else {
        div11.style.display = "block"
        display11 = 1
    }
}


var icon11 = 0

function changeImage11() {
    if (icon11 == 0) {
        var img = document.getElementById("image11")
        img.src = 'images/image2.png'
        icon11 = 1
    }
    else {
        var img = document.getElementById("image11")
        img.src = 'images/image1.png'
        icon11 = 0
    }
}