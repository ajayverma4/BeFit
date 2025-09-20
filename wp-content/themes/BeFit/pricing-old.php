<?php /* Template Name: pricing */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="why-section-1-bg pricing-page-section-1">
    <div class="container">
        <div class="row pricing-section-1">
            <div class="col-md-12">
                <div class="pricing-section-1-title">
                    <?php the_field("section_1_title"); ?>
                </div>
                <h1><?php the_field("section_1_heading"); ?></h1>
                <?php the_field("section_1_content"); ?>
                <?php $fea = get_field("section_1_option_button");
                        if ($fea == "Show") { ?>
                <div class="row about-section-2">
                    <div class="col-md-6 about-section-2-left">
                        <div class="about-section-2-left-description"
                            style="background-image: url('<?php the_field("section_1_background_image"); ?>');">
                            <h2><?php the_field("section_1_left_title"); ?></h2>
                        </div>
                    </div>
                    <div class="col-md-6 about-section-2-right">
                        <div class="about-section-2-right-description">
                            <?php the_field("section_1_right_content"); ?>
                        </div>
                    </div>
                </div>
                <?php }
                        if ($fea == "Hide") { ?>
                <?php } ?>
                <?php if (get_field("benefit_button")) : ?>
                <?php the_field("section_1_bottom_content"); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<section id="pricingSecs" class="pricing-page-section">
    <div class="pricingDiv">
        <div class="pricingBtnDiv">
            <div class="pricingBtns">
                <button id="monthly" class="btn1 active">Monthly</button>
                <button id="yearly" class="btn1">Yearly</button>
            </div>
            <div class="currencyBtns">
                <button id="usdBtn" class="btnCurrency">USD</button>
                <button id="inrBtn" class="btnCurrency active">INR</button>
            </div>
        </div>

        <div id="pricingSec1" class="pricingCards">
            <div class="pricingCard popular">
                <p class="popularPara">Most Popular</p>
                <p class="planPara">Business Plan</p>
                <h4 id="price1">$<span>59.00</span><br>/business/month</h4>
                <p class="planDetailPara">For businesses looking to onboard all team in a single subscription</p>
                <a href="/pricing">

                    <button class="btn2 purple pricing-business-buy-now-btn">Buy Now</button>
                </a>
                <div class="boardQuantity">
                    <button data-card="1" class="btnSmall minus">-</button>
                    <p id="count1"> 1</p>
                    <button data-card="1" class="btnSmall plus active">+</button>
                    <p>Boards</p>
                </div>
                <ul>
                    <li>Unlimited Users</li>
                    <li>All Social Media Channels <a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a></li>
                    <li>10000 Prospects/Business<a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a></li>
                    <li>Unlimited Emails<a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a>
                    </li>
                </ul>
            </div>
            <div class="pricingCard agency">

                <p class="planPara">Agency Plan</p>
                <h4 id="price2">$<span>29.00</span> <br>/business/month</h4>
                <p class="planDetailPara">For agencies looking to handle multiple businesses</p>
                <a href="/pricing">

                    <button class="btn2 gray pricing-agency-buy-now-btn">Buy Now</button>
                </a>
                <div class="boardQuantity">
                    <button data-card="2" class="btnSmall minus">-</button>
                    <p id="count2">1</p>
                    <button data-card="2" class="btnSmall plus active">+</button>
                    <p>Boards</p>
                </div>
                <ul>
                    <li>Unlimited Users</li>
                    <li>All Social Media Channels <a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a></li>
                    <li>10000 Prospects/Business<a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a></li>
                    <li>Unlimited Emails<a href=""><img
                                src="<?php echo get_template_directory_uri() ?>/images/infoIcon.svg" alt=""></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>


<div class="container">
    <div class="row">
        <div class="col-md-12 pricing-section-2">
            <?php // the_field("section_2_content"); ?>
        </div>
    </div>
</div>


<?php get_template_part("faq-part"); ?>







<script>
const monthlyBtn = document.getElementById('monthly');
const yearlyBtn = document.getElementById('yearly');
const usdBtn = document.getElementById('usdBtn');
const inrBtn = document.getElementById('inrBtn');
const price1 = document.getElementById('price1');
const price2 = document.getElementById('price2');
const count1 = document.getElementById('count1');
const count2 = document.getElementById('count2');

let currency = 'INR';
let period = 'monthly';
let basePrice1 = 59;
let basePrice2 = 29;
let rateInr1 = 4800;
let rateInr2 = 2400;

function resetSubscriptionCounts() {
    count1.textContent = '1';
    count2.textContent = '1';
}

function updatePricing() {
    let price1Value = basePrice1;
    let price2Value = basePrice2;

    if (currency === 'INR') {
        price1Value = rateInr1;
        price2Value = rateInr2;
    }

    if (period === 'yearly') {
        price1Value *= 10;
        price2Value *= 10;
    }

    price1.innerHTML = `${currency === 'USD' ? '$' : '₹'}<span>${price1Value}</span>/business/${period}`;
    price2.innerHTML = `${currency === 'USD' ? '$' : '₹'}<span>${price2Value}</span>/business/${period}`;
}

monthlyBtn.addEventListener('click', () => {
    period = 'monthly';
    monthlyBtn.classList.add('active');
    yearlyBtn.classList.remove('active');
    resetSubscriptionCounts(); // Reset counts when switching
    updatePricing();
});

yearlyBtn.addEventListener('click', () => {
    period = 'yearly';
    yearlyBtn.classList.add('active');
    monthlyBtn.classList.remove('active');
    resetSubscriptionCounts(); // Reset counts when switching
    updatePricing();
});

usdBtn.addEventListener('click', () => {
    currency = 'USD';
    usdBtn.classList.add('active');
    inrBtn.classList.remove('active');
    resetSubscriptionCounts(); // Reset counts when switching
    updatePricing();
});

inrBtn.addEventListener('click', () => {
    currency = 'INR';
    inrBtn.classList.add('active');
    usdBtn.classList.remove('active');
    resetSubscriptionCounts(); // Reset counts when switching
    updatePricing();
});

function updateCardPrice(cardNumber) {
    const count = cardNumber === 1 ? parseInt(count1.textContent) : parseInt(count2.textContent);
    let price = cardNumber === 1 ? basePrice1 : basePrice2;

    if (currency === 'INR') {
        price = cardNumber === 1 ? rateInr1 : rateInr2;
    }

    if (period === 'yearly') {
        price *= 10;
    }

    const totalPrice = price * count;
    if (cardNumber === 1) {
        price1.innerHTML = `${currency === 'USD' ? '$' : '₹'}<span>${totalPrice}</span>/business/${period}`;
    } else {
        price2.innerHTML = `${currency === 'USD' ? '$' : '₹'}<span>${totalPrice}</span>/business/${period}`;
    }
}

document.querySelector('.plus[data-card="1"]').addEventListener('click', () => {
    count1.textContent = parseInt(count1.textContent) + 1;
        (1);
});

document.querySelector('.minus[data-card="1"]').addEventListener('click', () => {
    const newCount = parseInt(count1.textContent) - 1;
    if (newCount > 0) {
        count1.textContent = newCount;
        updateCardPrice(1);
    }
});

document.querySelector('.plus[data-card="2"]').addEventListener('click', () => {
    count2.textContent = parseInt(count2.textContent) + 1;
    updateCardPrice(2);
});

document.querySelector('.minus[data-card="2"]').addEventListener('click', () => {
    const newCount = parseInt(count2.textContent) - 1;
    if (newCount > 0) {
        count2.textContent = newCount;
        updateCardPrice(2);
    }
});

// Initial setup
updatePricing();
</script>


<script>
    
    function handlePlanSelection(planType) {
    event.preventDefault();

    let businessCount = parseInt(document.getElementById('count1').textContent);
    let agencyCount = parseInt(document.getElementById('count2').textContent);

    let currency = document.querySelector('.btnCurrency.active').textContent.trim();
    let period = document.querySelector('.btn1.active').textContent.trim().toLowerCase();

    let selectedPlan, selectedQuantity, planInfo;

    if (planType === "business" && businessCount > 0) {
        selectedPlan = "business";
        selectedQuantity = businessCount;
    } else if (planType === "agency" && agencyCount > 0) {
        selectedPlan = "agency";
        selectedQuantity = agencyCount;
    } else {
        alert("Please select a plan.");
        return;
    }

    let planInfoMap = {
        'INR': {
            'agency': { 'monthly': '679363f499fa6f245c82ab6f', 'yearly': '679363f499fa6f245c82ab71' },
            'business': { 'monthly': '679363f499fa6f245c82ab70', 'yearly': '679363f499fa6f245c82ab72' }
        },
        'USD': {
            'agency': { 'monthly': '679363f499fa6f245c82ab73', 'yearly': '679363f499fa6f245c82ab75' },
            'business': { 'monthly': '679363f499fa6f245c82ab74', 'yearly': '679363f499fa6f245c82ab76' }
        }
    };

    planInfo = planInfoMap[currency][selectedPlan][period];

    let redirectUrl = `https://app.manageplus.io/auth/register/1?plan_info=${planInfo}&currency=${currency}&quantity=${selectedQuantity}&period=${period}`;
    
    window.location.href = redirectUrl;
}

document.querySelectorAll('.pricing-business-buy-now-btn').forEach(button => {
    button.addEventListener('click', function () {
        handlePlanSelection("business");
    });
});

document.querySelectorAll('.pricing-agency-buy-now-btn').forEach(button => {
    button.addEventListener('click', function () {
        handlePlanSelection("agency");
    });
});

</script>


<?php endwhile;
endif; ?>
<?php get_footer() ?> 
