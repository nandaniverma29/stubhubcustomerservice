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
        <h1>Stubhub Report privacy policy</h1>
        <p>Last update: January 28, 2025</p>
        <p>This privacy policy has been compiled to better serve those who are concerned with how their ‘Personally Identifiable Information’ (PII) is being used online.</p>

        <p>PII, as described in US privacy law and information security, is information that can be used on its own or with other information to identify, contact, or locate a single person, or to identify an individual in context.</p>
        <p>Please read our privacy policy carefully to get a clear understanding of how we collect, use, protect or otherwise handle your Personally Identifiable Information in accordance with our website.</p>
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
        
       <strong>What personal information do we collect from the people that visit our blog, website or app?</strong>
        <p>We do not collect information from visitors of our site.</p>
        <strong>When do we collect information?</strong>
        <p class="mt-5 mb-4">We collect information from you when you subscribe to a newsletter, respond to a survey, fill out a form or enter information on our site.</p>

        <strong>How do we use your information?</strong>

        <p class="mt-5 mb-4">We may use the information we collect from you when you register, make a purchase, sign up for our newsletter, respond to a survey or marketing communication, or surf the website.</p>
        <strong>How do we protect your information?</strong>

        <p>We only provide articles and information. We never ask for credit card numbers. We use regular Malware Scanning.</p>

       
        <p class="mt-5 mb-4">We only provide articles and information. We never ask for personal or private information like names, email addresses, or credit card numbers.</p>

        
        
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
         
          
         
        <p>You can choose to have your computer warn you each time a cookie is being sent, or you can choose to turn off all cookies. You do this through your browser settings. Since browser is a little different, look at your browser’s Help Menu to learn the correct way to modify your cookies.</p>

        <p>If you turn cookies off, some features will be disabled. that make your site experience more efficient and may not function properly.</p>

          <strong>Third-party disclosure</strong>
          <p>We do not sell, trade, or otherwise transfer to outside parties your Personally Identifiable Information.</p>

          <strong>Third-party links</strong>
          <p>We do not include or offer third-party products or services on our website.</p>

          <strong>Google</strong>
          <p>Google’s advertising requirements can be summed up by Google’s Advertising Principles. They are put in place to provide a positive experience for users.</p>

          <strong>We use Google AdSense Advertising on our website.</strong>
          <p>Google, as a third-party vendor, uses cookies to serve ads on our site. Google’s use of the DART cookie enables it to serve ads to our users based on previous visits to our site and other sites on the Internet. Users may opt-out of the use of the DART cookie by visiting the Google Ad and Content Network privacy policy.</p>

          <p>We have implemented the following remarketing with Google AdSense and DoubleClick Platform Integration.</p>

          <p>We, along with third-party vendors such as Google use first-party cookies (such as the Google Analytics cookies) and third-party cookies (such as the DoubleClick cookie) or other third-party identifiers together to compile data regarding user interactions with ad impressions and other ad service functions as they relate to our website.</p>

          <p><b>Opting out:</b>
          Users can set preferences for how Google advertises to you using the Google Ad Settings page. Alternatively, you can opt out by visiting the Network Advertising Initiative Opt Out page or by using the Google Analytics Opt Out Browser add on.</p>


          <strong>California Online Privacy Protection Act</strong>
          <p>CalOPPA is the first state law in the nation to require commercial websites and online services to post a privacy policy. The law’s reach stretches well beyond California to require any person or company in the United States (and conceivably the world) that operates websites collecting Personally Identifiable Information from California consumers to post a conspicuous privacy policy on its website stating exactly the information being collected and those individuals or companies with whom it is being shared.</p>

          <strong>According to CalOPPA, we agree to the following:</strong>
          <p>Users can visit our site anonymously.</p>
          <p>Once this privacy policy is created, we will add a link to it on our home page or as a minimum, on the first significant page after entering our website.</p>

          <p>Our Privacy Policy link includes the word ‘Privacy’ and can easily be found on the page specified above.</p>
          <p>You will be notified of any Privacy Policy changes on our Privacy Policy Page.</p>

          <strong>How does our site handle Do Not Track signals?</strong>
          <p>We honor Do Not Track signals and Do Not Track, plant cookies, or use advertising when a Do Not Track (DNT) browser mechanism is in place.</p>

          <strong>Does our site allow third-party behavioral tracking?</strong>

          <p>It’s also important to note that we do not allow third-party behavioral tracking</p>

          <strong>COPPA (Children Online Privacy Protection Act)</strong>
          <p>When it comes to the collection of personal information from children under the age of 13 years old, the Children’s Online Privacy Protection Act (COPPA) puts parents in control. The Federal Trade Commission, United States’ consumer protection agency, enforces the COPPA Rule, which spells out what operators of websites and online services must do to protect children’s privacy and safety online.</p>

          <p>We do not specifically market to children under the age of 13 years old.</p>

          <strong>Fair Information Practices</strong>
          <p>The Fair Information Practices Principles form the backbone of privacy law in the United States and the concepts they include have played a significant role in the development of data protection laws around the globe. Understanding the Fair Information Practice Principles and how they should be implemented is critical to comply with the various privacy laws that protect personal information.</p>

          <p>In order to be in line with Fair Information Practices we will take the following responsive action, should a data breach occur: We will notify you via email within 1 business day</p>

          <p>We also agree to the Individual Redress Principle which requires that individuals have the right to legally pursue enforceable rights against data collectors and processors who fail to adhere to the law. This principle requires not only that individuals have enforceable rights against data users, but also that individuals have recourse to courts or government agencies to investigate and/or prosecute non-compliance by data processors.</p>

          <strong>CAN SPAM Act</strong>
          <p>The CAN-SPAM Act is a law that sets the rules for commercial email, establishes requirements for commercial messages, gives recipients the right to have emails stopped from being sent to them, and spells out tough penalties for violations.</p>
          <p>We collect your email address in order to:</p>
          <p>To be in accordance with CANSPAM, we agree to the following:</p>
          <ul>
            <li> Not use false or misleading subjects or email addresses.</li>
            <li> Identify the message as an advertisement in some reasonable way.</li>
            <li>Include the physical address of our business or site headquarters.</li>
            <li> Monitor third-party email marketing services for compliance, if one is used.</li>
            <li> Honor opt-out/unsubscribe requests quickly.</li>
            <li>Allow users to unsubscribe by using the link at the bottom of each email.</li>
          </ul>
          <p>If at any time you would like to unsubscribe from receiving future emails, you can email us at</p>
          <ul>
            <li> Follow the instructions at the bottom of each email.</li>
          </ul>
          <p>and we will promptly remove you from ALL correspondence.</p>
          <strong>Advertising</strong>
          <p>This Site is affiliated with CMI Marketing, Inc., d/b/a Raptive (“Raptive”) for the purposes of placing advertising on the Site, and Raptive will collect and use certain data for advertising purposes. To learn more about Raptive’s data usage, click here: https://raptive.com/creator-advertising-privacy-statement/content_copy</p>

            <strong>Contacting Us</strong>
            <p>If there are any questions regarding this privacy policy, you may contact us using the information below.</p>
            <p>Stubhub.org</p>
            <p>Stubhubc@gmail.com</p>
        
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









