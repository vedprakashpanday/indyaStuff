@extends('common.masterlayout')

@section('title', 'Privacy & Policy')

@push('link')
<style>
    @page {
        margin: 40px 50px;
    }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        color: #333;
        line-height: 1.6;
        font-size: 12pt;
    }
    h1, h3 {
        color: #6c2c91;
        text-align: center;
        margin-bottom: 10px;
    }
    h2 {
        color: #6c2c91;
        text-align: start;
        margin-bottom: 10px;
        font-size: 16pt;
        margin-top: 25px;
    }
    h1 {
        font-size: 20pt;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    p, li {
        text-align: justify;
    }
    ul {
        margin: 0 0 10px 25px;
    }
    .section {
        margin-bottom: 20px;
    }
    .footer {
        text-align: center;
        font-size: 10pt;
        color: #777;
        margin-top: 30px;
        border-top: 1px solid #ccc;
        padding-top: 10px;
    }
    .header {
        text-align: center;
        border-bottom: 2px solid #6c2c91;
        padding-bottom: 5px;
        margin-bottom: 20px;
    }
    .header img {
        width: 70px;
        margin-bottom: 5px;
    }
</style>
@endpush

@section('main')
<section class="py-5" style="background-color:#f9f7f4;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="background-color:#ffffff;">
          <div class="card-body p-5">

            <div class="header">
              <img src="{{ asset('assets/images/logo.png') }}" alt="Indyastuff Logo">
              <h1>Privacy & Policy</h1>
              {{-- <p><em>“Luxury starts with your first choice.”</em></p> --}}
            </div>

            <div class="content">
              <div class="section">
                <p>
                  At Indyastuff, we value your trust and respect your privacy. This Privacy Policy describes how we collect, use, disclose, and protect your personal information when you visit our website or make a purchase from us. By using our services, you agree to the practices described below.
                </p>
              </div>

              <div class="section">
                <h2>1. About Indyastuff</h2>
                <p>Indyastuff is an organization that specializes in traditional Indian sarees, including Mithila Painting Sarees, Banarasi Sarees, and other handcrafted sarees. We primarily sell our products to customers in the United States and the United Kingdom.</p>
              </div>

              <div class="section">
                <h2>2. Information We Collect</h2>
                <p>We may collect the following types of information from you:</p>
                <p><strong>A. Personal Information</strong></p>
                <ul>
                  <li>Full name</li>
                  <li>Email address</li>
                  <li>Phone number</li>
                  <li>Billing and shipping address</li>
                  <li>Payment details (processed securely via third-party payment gateways)</li>
                </ul>
                <p><strong>B. Non-Personal Information</strong></p>
                <ul>
                  <li>Browser type, device type, and operating system</li>
                  <li>IP address and location data</li>
                  <li>Website usage patterns through cookies or similar technologies</li>
                </ul>
              </div>

              <div class="section">
                <h2>3. How We Use Your Information</h2>
                <ul>
                  <li>To process and deliver your orders</li>
                  <li>To communicate with you about your order status or inquiries</li>
                  <li>To send promotional offers or updates (only with your consent)</li>
                  <li>To improve our website, products, and customer experience</li>
                  <li>To comply with legal obligations</li>
                </ul>
              </div>

              <div class="section">
                <h2>4. How We Share Your Information</h2>
                <p>We do not sell or rent your personal information to any third party. However, we may share your information with trusted service providers for:</p>
                <ul>
                  <li>Payment processing (e.g., Stripe, PayPal, etc.)</li>
                  <li>Shipping and logistics partners</li>
                  <li>Website analytics and marketing tools (e.g., Google Analytics, Meta Ads)</li>
                </ul>
                <p>All third-party partners are required to handle your information securely and in compliance with applicable privacy laws.</p>
              </div>

              <div class="section">
                <h2>5. Data Protection & Security</h2>
                <p>We implement appropriate technical and organizational measures to protect your information against unauthorized access, loss, misuse, or alteration. While we take every precaution, please note that no online data transmission is 100% secure.</p>
              </div>

              <div class="section">
                <h2>6. Cookies Policy</h2>
                <ul>
                  <li>Enhance your browsing experience</li>
                  <li>Remember your preferences</li>
                  <li>Analyze site traffic</li>
                </ul>
                <p>You can manage or disable cookies through your browser settings.</p>
              </div>

              <div class="section">
                <h2>7. Your Rights (For UK & US Customers)</h2>
                <ul>
                  <li>Right to access the personal data we hold about you</li>
                  <li>Right to request correction or deletion of your data</li>
                  <li>Right to object to or restrict processing of your data</li>
                  <li>Right to withdraw consent for marketing communications</li>
                </ul>
                <p>To exercise these rights, contact us at <strong>indyastuff21@gmail.com</strong>.</p>
              </div>

              <div class="section">
                <h2>8. Data Retention</h2>
                <ul>
                  <li>Fulfill your orders</li>
                  <li>Comply with legal or accounting obligations</li>
                  <li>Resolve disputes</li>
                </ul>
              </div>

              <div class="section">
                <h2>9. International Data Transfers</h2>
                <p>As Indyastuff operates from India and serves customers in the US and UK, your information may be transferred and processed in countries outside your jurisdiction. We ensure appropriate safeguards are in place to protect your data.</p>
              </div>

              <div class="section">
                <h2>10. Updates to This Policy</h2>
                <p>We may update this Privacy Policy from time to time. The latest version will always be available on our website with the effective date indicated above.</p>
              </div>

              <div class="section">
                <h2>11. Contact Us</h2>
                <p>If you have any questions or concerns about this Privacy Policy or our data handling practices, please contact us:</p>
                <p><strong>Indyastuff</strong><br>
                Email: indyastuff21@gmail.com<br>
                Phone: 8986235644<br>
                Website: www.indyastuff.com</p>
              </div>

              <div class="footer">
                <p>Last Updated: {{ date('F Y') }} </p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection


