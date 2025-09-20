<?php /* Template Name: pricing-page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>


<div class="container">




    <div class="section-2">


        <div class="pricingBtns">
            <button id="monthly" class="btn1 active">Monthly</button>
            <button id="yearly" class="btn1">Yearly</button>
        </div>
        <div class="currencyBtns">
            <button id="usdBtn" class="btnCurrency">USD</button>
            <button id="inrBtn" class="btnCurrency active">INR</button>
        </div>

        <div class="row pricing-section-2-repeater">
            <?php if (have_rows('pricing_repeater')) : $i=1; ?>
            <?php while (have_rows('pricing_repeater')) : the_row(); ?>
            <div class="col-6">
                <div class="popular-card">
                    <div class="pricing_repeater_tittle_1">
                        <?php the_sub_field("pricing_repeater_tittle_1");?>
                    </div>
                    <div class="pricing_repeater_tittle_2">
                        <?php the_sub_field("pricing_repeater_tittle_2");?>
                    </div>


                  
                        <div id="price<?php echo $i;?>" class="pricing_repeater_59">
                            <?php the_sub_field("pricing_repeater_59");?>
                        
                    </div>


                    <div class="pricing_business_plan_content">
                        <?php the_sub_field("pricing_business_plan_content");?>
                    </div>


                    <div class="boardQuantity">
                        <button data-card="<?php echo $i;?>" class="btnSmall minus">-</button>
                        <p id="count<?php echo $i;?>">1</p>
                        <button data-card="<?php echo $i;?>" class="btnSmall plus active">+</button>
                        <p>Boards</p>
                    </div>

                    <a href="/pricing">
                        <button class="btn2 purple pricing-business-buy-now-btn">
                            <?php the_sub_field("pricing_business_plan_botton");?>
                        </button>
                    </a>
                    <div class="pricing_business_plan_points_1">
                        <?php the_sub_field("pricing_business_plan_points_1");?>
                    </div>
                    <div class="pricing_business_plan_points_2">
                        <?php the_sub_field("pricing_business_plan_points_2");?>
                    </div>
                    <form name="form1" id="form1" action="/action_page.php">



                        <select class="productDropdown" data-card="<?php echo $i; ?>">

                            <option value="" selected="selected"><?php the_sub_field("dropdown_1");?></option>
                            <option value="" selected="selected"><?php the_sub_field("dropdown_2");?> </option>
                            <option value="" selected="selected"> <?php the_sub_field("dropdown_3");?></option>
                            <option value="" selected="selected"><?php the_sub_field("dropdown_4");?> </option>
                            <option value="" selected="selected"> <?php the_sub_field("dropdown_5");?></option>
                        </select>
                    </form>
                    <div class="pricing_business_plan_points_3">
                        <?php the_sub_field("pricing_business_plan_points_3");?>
                    </div>
                    <div class="pricing_business_plan_points_4">
                        <?php the_sub_field("pricing_business_plan_points_4");?>
                    </div>


                </div>
            </div>
            <?php $i++; endwhile; ?>
            <?php endif; ?>


        </div>


    </div>

</div>
</div>




</div>

<div class="card">
    <h3>Business Plan</h3>
    <p>₹<span class="price">100</span>/workspace/month</p>
    <select class="contact-select">
        <option value="2000 ">2000 Contacts</option>
        <option value="5000">5000 Contacts</option>
        <option value="10000">10000 Contacts</option>
    </select>
</div>

<div class="card">
    <h3>Agency Plan</h3>
    <p>₹<span class="price">100</span>/workspace/month</p>
    <select class="contact-select">
        <option value="2000">2000 Contacts</option>
        <option value="5000">5000 Contacts</option>
        <option value="10000">10000 Contacts</option>
    </select>
</div>



<script>
document.querySelectorAll('.contact-select').forEach(dropdown => {
    dropdown.addEventListener('change', function() {
        const card = this.closest('.card');
        const price = card.querySelector('.price');
        price.textContent = this.value;
    });
});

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


function updatePrice() {
    const dropdown = document.getElementById("productDropdown");
    const selectedPrice = dropdown.value;
    document.getElementById("price").textContent = selectedPrice;
}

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
            'agency': {
                'monthly': '679363f499fa6f245c82ab6f',
                'yearly': '679363f499fa6f245c82ab71'
            },
            'business': {
                'monthly': '679363f499fa6f245c82ab70',
                'yearly': '679363f499fa6f245c82ab72'
            }
        },
        'USD': {
            'agency': {
                'monthly': '679363f499fa6f245c82ab73',
                'yearly': '679363f499fa6f245c82ab75'
            },
            'business': {
                'monthly': '679363f499fa6f245c82ab74',
                'yearly': '679363f499fa6f245c82ab76'
            }
        }
    };

    planInfo = planInfoMap[currency][selectedPlan][period];

    let redirectUrl =
        `https://app.manageplus.io/auth/register/1?plan_info=${planInfo}&currency=${currency}&quantity=${selectedQuantity}&period=${period}`;

    window.location.href = redirectUrl;
}

document.querySelectorAll('.pricing-business-buy-now-btn').forEach(button => {
    button.addEventListener('click', function() {
        handlePlanSelection("business");
    });
});

document.querySelectorAll('.pricing-agency-buy-now-btn').forEach(button => {
    button.addEventListener('click', function() {
        handlePlanSelection("agency");
    });
});
</script>




<?php endwhile;
        endif; ?>
<?php get_footer()?>