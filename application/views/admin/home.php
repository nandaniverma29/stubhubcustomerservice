<style>
  .rich-section {
  padding: 40px 0;
}

.contact-info h6 {
  font-size: 16px;
}

.rating-info img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
}

.search-form {
  display: flex;
  gap: 10px;
}

.search-form input {
  flex-grow: 1;
}

.company-list {
  list-style: none;
  padding: 0;
}

.company-list li {
  padding: 5px 0;
  font-size: 16px;
}

@media (max-width: 768px) {
  .contact-info,
  .rating-info,
  .company-contacts {
    /* text-align: center; */
  }
  
  .search-form {
    flex-direction: column;
  }
  
  .search-form button {
    width: 100%;
  }
}

.search-box {
  position: relative;
  width: 100%;
}

.search-box input {
  width: 100%;
  padding: 10px 40px 10px 15px; /* Right padding for icon space */
  border: 1px solid #ccc;
  border-radius: 5px;
}

.search-icon {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #666;
  font-size: 16px;
  cursor: pointer;
}

.search-box input:focus {
  outline: none;
  border-color: #333;
}
.bg-gray {
  background-color: #f0f0f0; /* Light Gray Color */
  padding: 20px; /* Adds space inside the column */
  border-radius: 5px; /* Optional: Makes edges rounded */
}

.most-popular ul {
  padding: 0;
  list-style: none;
}

.popular-item {
  display: flex;
  align-items: center;
  gap: 15px; /* Space between image and text */
}

.popular-item img {
  width: 100px;
  height: 100px;
  object-fit: cover;
}

.popular-item p {
  margin: 0;
  flex: 1;
}

.faq-section {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        .faq-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: bold;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .faq-answer {
            display: none;
            padding: 10px;
            font-size: 14px;
        }
</style>

<section class="customer-service">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 col-12">
        <h1>Stubhub Customer Service Contacts</h1>
        <p>Stubhub is an independent American ticket sales and distribution company. The company acts as an agent for clients to sell tickets via phone, online, or at a Stubhub location.</p>
      </div>

      <div class="col-md-4 col-12 mb-4 mt-4">
        <div class="contact-info">
          <h3>How to reach a person at Stubhub</h3>
          <h6 class="section-title-h4 thin mb-3">
            <i class="fa-solid fa-phone"></i> 
            <a href="tel:+1000-000-0000" class="text-dark">+1000-000-0000</a>
          </h6>
          <h6 class="section-title-h4">
          <i class="fa-solid fa-globe"></i>
            <a href="mailto:info@ticketsway.com" class="text-dark">Stubhub.com</a>
          </h6>
        </div>
      </div>



      <div class="col-md-4 col-12 mb-4 mt-4">
        <div class="rating-info ">
          <h3>Stubhub Responsiveness Rating</h3>
          <img src="<?php echo base_url()?>assets/images/ellote.webp" alt="Rating Image" class="img-fluid mb-3">
          <p>The Stubhub
            Responsiveness Rating scores companies based on how responsive they are to customers. Here's more information about our ratings.</p>
          <p>Want to know which companies have the best -- and worst -- customer service? Check out our Red List and Green List.</p>
        </div>
      </div>





      <!-- <div class="col-md-4 col-12">
        <div class="support-box p-3">
          <h5>What's Your Problem?</h5>
          <p>The Stubhub
              Report is supported by Stubhub
              Advocacy, a nonprofit organization that offers free advice and advocacy for consumers. If you need help with any problem, please contact us through this form. We’re always here to help.</p>
          <a href="<?php echo base_url()?>index.php/home/help" class="btn btn-outline-dark d-block text-center">Help</a>
        </div>
      </div> -->
    </div>
  </div>
</section>


<section class="rich-section">
  <div class="container">
    <div class="row">

    <div class="col-md-8 col-12">
        <div class="support-box p-3">
          <h5>What's Your Problem?</h5>
          <p>The Stubhub
              Report is supported by Stubhub
              Advocacy, a nonprofit organization that offers free advice and advocacy for consumers. If you need help with any problem, please contact us through this form. We’re always here to help.</p>
          <a href="<?php echo base_url()?>index.php/home/help" class="btn btn-outline-dark d-block text-center">Help</a>
        </div>
      </div>
      <!-- Contact Information -->
      <!-- <div class="col-md-4 col-12 mb-4">
        <div class="contact-info">
          <h3>How to reach a person at Stubhub</h3>
          <h6 class="section-title-h4 thin mb-3">
            <i class="fa-solid fa-phone"></i> 
            <a href="tel:+1000-000-0000" class="text-dark">+1000-000-0000</a>
          </h6>
          <h6 class="section-title-h4">
          <i class="fa-solid fa-globe"></i>
            <a href="mailto:info@ticketsway.com" class="text-dark">Stubhub.com</a>
          </h6>
        </div>
      </div> -->

      <!-- Responsiveness Rating -->
      <!-- <div class="col-md-4 col-12 mb-4">
        <div class="rating-info ">
          <h3>Stubhub Responsiveness Rating</h3>
          <img src="<?php echo base_url()?>assets/images/ellote.webp" alt="Rating Image" class="img-fluid mb-3">
          <p>The Stubhub
            Responsiveness Rating scores companies based on how responsive they are to customers. Here's more information about our ratings.</p>
          <p>Want to know which companies have the best -- and worst -- customer service? Check out our Red List and Green List.</p>
        </div>
      </div> -->

      <!-- Company Contacts -->
      <div class="col-md-4 col-12 bg-gray">
        <div class="company-contacts">
          <h3>Company Contacts</h3>
          <p>We publish the names and emails of customer service managers. Check out our directory.</p>
          
          <!-- Search Box with Icon Inside -->
          <div class="search-box">
            <input type="search" placeholder="Search Company Contacts" class="form-control">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
          </div>

          <ul class="company-list mt-3">
            <li><i class="fa-regular fa-user"></i> Uber</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> Lyft</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> PayPal</li>
            <!-- <hr> -->
            <!-- <li><i class="fa-regular fa-user"></i> Amazon</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> Airbnb</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> Uber</li> -->
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="py-5">
  <div class="container">
    <div class="row">    
      <div class="col-md-8">
        <div>
          <h3>What you need to know about Stubhub</h3>
          
          <p>We receive many complaints about Stubhub. We’ve advocated a range of Stubhub cases, from bad seats to botched refunds. Our latest involves someone whose tickets didn’t even exist. Also, this customer was not refunded despite not being able to see a show. The venue downgraded the customer’s seats and refused to issue a refund.</p>
        
        
          <h3>How to resolve a problem with Stubhub</h3>
          <p>In our experience, Stubhub is not only unresponsive to customers but also is litigious. It has threatened to sue this site for publishing executive contacts, which automatically resulted in a one-star rating. Here’s how to get a refund from Stubhub.</p>
          <p><b>Note:</b>If you’re having customer service trouble, please use our proven methods for fixing any consumer problem before contacting a manager.</p>

          <h3>We care about accuracy.</h3>

          <video src=""></video>
          <p>If any of the following email addresses bounce back or the phone numbers are incorrect, please report it to us immediately through this form.</p>

          <h4>Stubhub contact details</h4>
          <p>9348 Civic Center Drive</p>
          <p>Beverly Hills, CA 90210</p>
          <h4>Stubhub social media channels</h4>
          <h6 class="section-title-h4 thin mb-3">
            <i class="fa-brands fa-facebook"></i> 
            <a href="tel:+1000-000-0000" class="text-dark">facebook</a>
          </h6>
          <h6 class="section-title-h4">
            <i class="fa-brands fa-twitter"></i>
            <a href="mailto:info@ticketsway.com" class="text-dark">X</a>
          </h6>

          <p>Please check out our expert strategies for resolving a customer complaint before reaching out to an executive at Stubhub.</p>
      
          <h3>Stubhub executive customer service contacts</h3>
          <p><b>Primary Contact</b></p>
          <p>Scott Donowho</p>
          <p>SVP, Fan Experience Global</p>
          <p>9348 Civic Center Drive</p>
          <p>Beverly Hills, CA 90210
          </p>
          <p>scott.donowho@Stubhub.com</p>

          <h2 class="mb-4">Frequently asked questions about Stubhub</h2>
    
          <div class="faq-item">
              <div class="faq-question">
                  <span>What is Stubhub's customer service email address?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
                Stubhub does not provide a customer service email address.
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>What are Stubhub's customer service hours?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
              Representatives are available seven days a week from 9 a.m. to midnight at (800) 653-8000. For urgent matters, contact its 24-hour customer service line at (888) 514-4910.
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>How do I get a refund from Stubhub?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
                 <p>1.  Check eligibility by signing in to your My Account on the Stubhub website.</p>
                 <p>2. Click on the “request a refund” button on the website.</p>
                 <p>Your refund request will be processed using the original method of payment used during the ticket purchase. Depending on your bank’s processing time, the refund should appear in your account within 5-7 business days.</p>
                 <p>3. Event cancellation:</p>
                 <p>If an event is canceled, no action is required to obtain a refund.</p>
                 <p>The refund will be processed using the original payment method used at purchase. It should appear in your account within 14-21 days (exceptions include MLB games and the US Open).</p>
                 <p>Stubhub’s Fan Guarantee ensures you can receive a refund within 24 hours of purchase, no questions asked, subject to terms and conditions. After 24 hours, Customer Service is your go-to for all inquiries regarding the Stubhub refund policy</p>
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>What is Stubhub's customer service chat support?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
                
                <h2>Online chat:</h2>
                <ul>
                  <li>Sign in to your Stubhub account.</li>
                  <li>Find your order in My Tickets.</li>
                  <li>Select the Chat icon.</li>
                </ul>
                <p>You’ll receive assistance from an agent between 9 a.m. and midnight. Additionally, there’s a virtual assistant available 24/7 to guide you.</p>
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>How do I change a Stubhub service?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
                <p>Sign in to your Stubhub account, once logged in, select My Account and edit your profile.</p>
                <p>Any changes made to your My Account profile (including payment updates) will only affect future purchases and won’t impact past orders.</p>
              
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>How do I file a complaint with Stubhub customer service?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
                <p> To file a complaint with Stubhub customer service, follow these steps:</p>
                <p>1. Visit the ‘How to Contact Us’ page on the Stubhub website.</p>
                <p>2. Submit your complaint using the provided contact form.</p>
                <p>If you prefer to speak directly with a representative, you can call Stubhub at (800) 653-8000 from 9 a.m. to midnight.</p>
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>What payment methods does Stubhub accept?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
              <p>Accepted payment methods usually include credit/debit cards, PayPal, and sometimes services like Klarna or Afterpay.</p>
              </div>
          </div>

          <div class="faq-item">
              <div class="faq-question">
                  <span>Can I buy tickets as a gift?</span>
                  <i class="fa-solid fa-plus"></i>
              </div>
              <div class="faq-answer">
              <p>Yes, you can purchase tickets and transfer them to someone else via the Stubhub app or website.</p>
              </div>
          </div>


          <h4 class="mt-5 mb-3">How to get professional help with your Stubhub problem</h4>
          <p>If you need help with Stubhub, you can contact our advocacy team or just click the "Get Help" button. For immediate assistance, you can also send us a message on our Facebook group. Note: We do not charge for our advocacy.</p>

          <div class="text-center">
            <a href="<?php echo base_url()?>index.php/home/help" class="btn btn-outline-dark text-center">Get Help</a>
          </div>

          <p class="mt-3">DISCLAIMER: The names, numbers and email addresses on this page are provided for informational purposes and are believed to be reliable. However, they should in no way be construed as a guarantee of their accuracy by Stubhub
              .org. Company executives change their email addresses and phone numbers frequently to avoid contact with customers.</p>
          <p><b>If an email address bounces or a phone number is wrong, please </b>report it to us immediately through this form.</p>

          <p>This contact was published on <b>October 23, 2015</b> and updated on <b> November 29, 2024</b> .</p>

          

        
        </div>

        

        <div class="row gy-4"> 

          <h2 class="mb-4 mt-5">Related Posts</h2>

          <div class="col-md-3 col-sm-6">
              <div class="text-center">
                  <img src="<?php echo base_url()?>assets/images/re1.webp" alt="" class="img-fluid" style="height:150px;">
                  <a href="" class="d-block mt-2 text-dark text-decoration-none">
                      Hey, those aren’t the seats I bought on Stubhub – are they?
                  </a>
              </div>
          </div>
          <div class="col-md-3 col-sm-6">
              <div class="text-center">
                  <img src="<?php echo base_url()?>assets/images/re2.jpg" alt="" class="img-fluid" style="height:150px;">
                  <a href="" class="d-block mt-2 text-dark text-decoration-none">
                      Stubhub sent my refund to a closed credit card account! Now what?
                  </a>
              </div>
          </div>
          <div class="col-md-3 col-sm-6">
              <div class="text-center">
                  <img src="<?php echo base_url()?>assets/images/re3.webp" alt="" class="img-fluid" style="height:150px;">
                  <a href="" class="d-block mt-2 text-dark text-decoration-none">
                      Why won’t Stubhub refund this concert ticket? I want my money back!
                  </a>
              </div>
          </div>
          <div class="col-md-3 col-sm-6">
              <div class="text-center">
                  <img src="<?php echo base_url()?>assets/images/re4.webp" alt="" class="img-fluid" style="height:150px;">
                  <a href="" class="d-block mt-2 text-dark text-decoration-none">
                      How to get a refund from Stubhub
                  </a>
              </div>
          </div>
        </div>





      </div>








    <div class="col-md-4">
      <div>
        <h3>Subscribe to our free newsletter</h3>
        <p>Check out Stubhub
          Advocacy Today, our free, daily newsletter with links to your favorite commentary, tips and news about consumer advocacy. You’ll also connect with other readers who want to make the world a better place.</p>
        <form action="">
          <div class="form-group mb-3">
            <label for="">Name</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label for="">Email</label>
            <input type="email" class="form-control" required>
          </div>
          <div class="mb-5">
            <a href="#" class="btn btn-outline-dark text-center">Submit</a>
          </div>
        </form>
      </div>

      <!-- Most Popular Section -->
      <div class="most-popular">
        <h3>Most Popular</h3>
        <ul>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/angry-server.jpg" alt="">
            <p>Some Americans have stopped tipping. Should you, too?</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/why.webp" alt="">
            <p>Why does everyone want to get off the plane first? It’s exit envy!</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/which.webp" alt="">
            <p>Which hotel amenities do you really want? You won’t believe it!</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/how.webp" alt="">
            <p>How do you get out of a $28,000 timeshare mistake? Definitely not like this</p>
          </li>
        </ul>
      </div>

      <div class="most-popular">
        <h3 class="mt-4 mb-3">Ultimate Guides</h3>
        <ul>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/u1.webp" alt="">
            <p>The ultimate guide to finding your lost luggage</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/u2.jpg" alt="">
            <p>Here’s your insider guide to spring break travel in 2025</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/u3.jpg" alt="">
            <p>Here’s your ultimate guide to holiday travel</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/u4.jpg" alt="">
            <p>Eat this! The ultimate guide to travel food</p>
          </li>
        </ul>
      </div>


      <div class="most-popular">
        <h3 class="mt-4 mb-4">Advocacy</h3>
        <ul>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/a1.webp" alt="">
            <p>
            Airbnb canceled my booking, locked my account — and kept my money!</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/ad2.webp" alt="">
            <p>A Booking.com booking blunder! Can I get a full refund for this flight?</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/ad3.webp" alt="">
            <p>Hertz ran out of cars. Why is Booking.com keeping $65 for my rental?</p>
          </li>
          <hr>
          <li class="popular-item">
            <img src="<?php echo base_url()?>assets/images/ad4.webp" alt="">
            <p>A SIM swapping nightmare leads to a $3,809 bill from Best Buy. Can Chase help?</p>
          </li>
        </ul>
      </div>


      <div class="most-popular">
        <h3 class="mt-4 mb-3">More from Stubhub Confidential</h3>
        <h6>Consumer Alert: Is the Consumer Financial Protection Bureau dead?</h6>
        <p>February 10, 2025 <br>
        by Christopher Stubhub
        </p>
        <p>The U.S. government has cut funding to the watchdog agency, effectively shutting it down. What does that mean for you?</p>
      
        <hr>
        <h6>Is the travel industry profiting from smoking?</h6>
        <p>February 9, 2025 <br>
          by Christopher Stubhub
        </p>
        <p>Those smoke-free promises have gone up in smoke in some places. Now you'll pay to light up — or worse.</p>

        <hr>

        <h6>A cap credit on card interest rates?</h6>
        <p>February 7, 2025 <br>
        by Christopher Stubhub
        </p>
        <p>A bipartisan Senate bill would limit interest rates to 10 percent. Maybe it's time to have an honest conversation about credit cards.</p>

        <hr>

        <h6>Consumer Alert: A blanket of snow can lead to this common car rental scam</h6>
        <p>February 3, 2025 <br>
        by Christopher Stubhub
        </p>
        <p>Don't get dinged by one of the oldest "gotchas" in the rental playbook.</p>

        <hr>

        <h6>Are you the worst passenger on the plane?</h6>
        <p>February 2, 2025 <br>
        by Christopher Stubhub
        </p>
        <p>You are if you do this, but here's how to avoid it</p>

      </div>


    </div>
    </div>
  </div>
</section>








<script>
    document.querySelectorAll(".faq-question").forEach(item => {
        item.addEventListener("click", function() {
            let answer = this.nextElementSibling;
            let icon = this.querySelector("i");

            if (answer.style.display === "block") {
                answer.style.display = "none";
                icon.classList.replace("fa-minus", "fa-plus");
            } else {
                document.querySelectorAll(".faq-answer").forEach(a => a.style.display = "none");
                document.querySelectorAll(".faq-question i").forEach(i => i.classList.replace("fa-minus", "fa-plus"));

                answer.style.display = "block";
                icon.classList.replace("fa-plus", "fa-minus");
            }
        });
    });
</script>
