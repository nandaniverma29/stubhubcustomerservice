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
      <div class="col-md-8 col-12">
        <h1>Contact the Stubhub Report</h1>
        <p>Here’s how to reach the Stubhub Report if you have a question, comment or problem.</p>

        <h5>If you have a problem with a company</h5>
        <p>If you’re having trouble with a business — any business — and you’ve hit a dead end, we’re here to help. <strong>Our consumer advocacy team at Stubhub Advocacy investigates problems and finds solutions.</strong> There is no charge for our advocacy.</p>
      </div>
      <div class="col-md-4 col-12">
        <div class="support-box p-3">
          <h5>What's Your Problem?</h5>
          <p>The Stubhub Report is supported by Stubhub Advocacy, a nonprofit organization that offers free advice and advocacy for consumers. If you need help with any problem, please contact us through this form. We’re always here to help.</p>
          <a href="<?php echo base_url()?>index.php/home/help" class="btn btn-outline-dark d-block text-center">Help</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="rich-section">
  <div class="container">
    <div class="row">
      <!-- Contact Information -->
      <div class="col-md-8 col-12 mb-4">
        
        <ul>
          <li><b>For immediate help.</b> Check out the Stubhub Advocacy Facebook group, where we have a team of advocates who can answer your questions quickly.</li>
          <li><b>FAQs:</b> Before submitting, check our frequently asked questions to see if your question has already been answered.</li>
          <li><b>Submit your case:</b> Visit our consumer advocacy site to share the details of your case.</li>
        </ul>

        <strong>If you have a news tip</strong>
        <p class="mt-5 mb-4">At the Stubhub Report, our mission is simple: We hold companies and institutions accountable, ensuring that consumers like you get the treatment you deserve. To do this, we rely on one thing: evidence.</p>

        <p class="mt-5 mb-4">Have you encountered a troubling situation that needs attention? Do you have a tip for a story we should investigate? Are there documents, emails, or other materials that could help us uncover the truth?</p>

        <a href="#" class="text-dark mt-5 mb-4"><u>Contact us securely and confidentially now through Proton Mail.</u></a>

        <h4 class="mt-5 mb-4">If you want to reach Christopher Stubhub</h4>

        <p class="mt-5 mb-4">Fill out the form below to get in touch directly with Christopher Stubhub. Fill out the form below to get in touch directly with Christopher Stubhub. Note: Please do not use this form for business pitches or other commercial offers.</p>
      </div>

     
     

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
            <hr>
            <li><i class="fa-regular fa-user"></i> Amazon</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> Airbnb</li>
            <hr>
            <li><i class="fa-regular fa-user"></i> Uber</li>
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
          <h3>Contact</h3>
          
          <form action="">
            <div class="form-group mb-4">
              <label for="">Name</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="form-group mb-4">
              <label for="">Email</label>
              <input type="email" class="form-control" required>
            </div>
            <div class="form-group mb-4">
              <label for="">Subject</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="form-floating">
              <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
              <label for="floatingTextarea">Comments</label>
            </div>
            <div class="mb-5 mt-4">
              <a href="" class="btn btn-dark">submit</a>
            </div>
          </form>
          
          <p>You can also reach Stubhub by email or call him at (202) 370-7934. Or you can join him on social media:</p>

          <ul>
            <li>Facebook</li>
            <li>Instagram</li>
            <li>LinkedIn</li>
            <li>X</li>
          </ul>
        
        </div>

      </div>



    <div class="col-md-4">
      <div>
        <h3>Subscribe to our free newsletter</h3>
        <p>Check out Stubhub Advocacy Today, our free, daily newsletter with links to your favorite commentary, tips and news about consumer advocacy. You’ll also connect with other readers who want to make the world a better place.</p>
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
        by Christopher Stubhub</p>
        <p>The U.S. government has cut funding to the watchdog agency, effectively shutting it down. What does that mean for you?</p>
      
        <hr>
        <h6>Is the travel industry profiting from smoking?</h6>
        <p>February 9, 2025 <br>
          by Christopher Stubhub</p>
        <p>Those smoke-free promises have gone up in smoke in some places. Now you'll pay to light up — or worse.</p>

        <hr>

        <h6>A cap credit on card interest rates?</h6>
        <p>February 7, 2025 <br>
        by Christopher Stubhub</p>
        <p>A bipartisan Senate bill would limit interest rates to 10 percent. Maybe it's time to have an honest conversation about credit cards.</p>

        <hr>

        <h6>Consumer Alert: A blanket of snow can lead to this common car rental scam</h6>
        <p>February 3, 2025 <br>
        by Christopher Stubhub</p>
        <p>Don't get dinged by one of the oldest "gotchas" in the rental playbook.</p>

        <hr>

        <h6>Are you the worst passenger on the plane?</h6>
        <p>February 2, 2025 <br>
        by Christopher Stubhub</p>
        <p>You are if you do this, but here's how to avoid it</p>

      </div>


    </div>
    </div>
  </div>
</section>









