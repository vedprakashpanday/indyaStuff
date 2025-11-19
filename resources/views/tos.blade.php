@extends('common.masterlayout')

@section('title', 'Terms of Service – Indyastuff')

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
              <h1>Terms of Service</h1>
            </div>

            <div class="content">

              <div class="section">
                <p><strong>Effective Date:</strong> {{ date('F d, Y') }} <br>
                <strong>Website:</strong> <a href="https://www.indyastuff.com" target="_blank" style="color:#6c2c91;text-decoration:none;">www.indyastuff.com</a><br>
                <strong>Company:</strong> Indyastuff (India)</p>

                <p>Welcome to <strong>Indyastuff</strong>. By accessing or using our website, services, or purchasing our products, you agree to comply with and be bound by these Terms of Service. Please read them carefully before using our platform.</p>
                <p>If you do not agree with any part of these Terms, you must discontinue using our website.</p>
              </div>

              <div class="section">
                <h2>1. Use of Website</h2>
                <ul>
                  <li>You must be at least 18 years old to use or make purchases from our website.</li>
                  <li>You agree not to misuse our website, interfere with operations, or attempt unauthorized access.</li>
                  <li>All content, images, product descriptions, and branding on Indyastuff are the intellectual property of Indyastuff and cannot be copied or reproduced without permission.</li>
                </ul>
              </div>

              <div class="section">
                <h2>2. Product Information</h2>
                <p>We specialize in selling premium sarees such as Mithila Painting Sarees, Banarasi Sarees, Silk Sarees, Handloom Sarees, and more.</p>
                <p>Each product is handcrafted or uniquely designed; therefore, minor variations in color, texture, or design may occur. These variations are not considered defects.</p>
              </div>

              <div class="section">
                <h2>3. Pricing & Payments</h2>
                <ul>
                  <li>All prices displayed on the website are in INR or the selected currency.</li>
                  <li>International customers (USA, UK, etc.) are responsible for currency conversion charges set by their banks or payment providers.</li>
                  <li>We accept payments through secure gateways. By completing a purchase, you authorize Indyastuff to charge your selected payment method.</li>
                </ul>
              </div>

              <div class="section">
                <h2>4. Shipping & Delivery</h2>
                <p>We ship orders from India to international destinations. Shipping timelines, charges, and policies are defined in our Shipping Policy.</p>
                <p>Once an order is shipped, Indyastuff is not liable for delays caused by customs, courier partners, or natural events.</p>
              </div>

              <div class="section">
                <h2>5. Customs, Duties & Taxes</h2>
                <p>For international orders:</p>
                <ul>
                  <li>Customers are responsible for import duties, customs fees, VAT, or additional charges imposed by their country.</li>
                  <li>Indyastuff is not responsible for customs delays or charges applied at the destination.</li>
                </ul>
              </div>

              <div class="section">
                <h2>6. Returns, Refunds & Exchanges</h2>
                <p>Our Refund Policy clearly outlines the rules regarding returns, refunds, and eligibility:</p>
                <ul>
                  <li>Refunds are provided only for damaged, defective, or incorrect items.</li>
                  <li>A return must be approved before shipping the product back.</li>
                  <li>Customized sarees are not eligible for return.</li>
                </ul>
                <p>Please refer to the full <a href="{{ route('rp') }}" style="color:#6c2c91;text-decoration:underline;">Refund Policy</a> on our website.</p>
              </div>

              <div class="section">
                <h2>7. Order Cancellation</h2>
                <ul>
                  <li>Orders can be cancelled within 12 hours of purchase if not shipped.</li>
                  <li>Once shipped, cancellation is not possible.</li>
                </ul>
              </div>

              <div class="section">
                <h2>8. Accuracy of Information</h2>
                <p>We make every effort to provide accurate product descriptions, pricing, and availability. However, Indyastuff reserves the right to modify product details, prices, or availability without prior notice.</p>
              </div>

              <div class="section">
                <h2>9. Prohibited Activities</h2>
                <ul>
                  <li>Using the website for fraudulent or illegal purposes.</li>
                  <li>Violating intellectual property rights.</li>
                  <li>Uploading harmful code, malware, or scripts.</li>
                  <li>Engaging in activities that disrupt website functionality.</li>
                </ul>
                <p>Violation may lead to termination of access without notice.</p>
              </div>

              <div class="section">
                <h2>10. Third-Party Services</h2>
                <p>We may use third-party courier services, payment gateways, and tracking tools. Indyastuff is not responsible for issues arising from third-party platforms.</p>
              </div>

              <div class="section">
                <h2>11. Intellectual Property Rights</h2>
                <p>All content on Indyastuff—including images, product designs, logos, videos, and text—is the property of Indyastuff. Unauthorized copying, reproduction, or resale of our saree designs or artwork (including Mithila artwork) is strictly prohibited.</p>
              </div>

              <div class="section">
                <h2>12. Account Responsibility</h2>
                <ul>
                  <li>If you create an account on Indyastuff, you are responsible for maintaining the confidentiality of your login details.</li>
                  <li>You agree to notify us immediately of unauthorized access or misuse.</li>
                </ul>
              </div>

              <div class="section">
                <h2>13. Limitation of Liability</h2>
                <ul>
                  <li>Indyastuff is not liable for losses due to improper product use.</li>
                  <li>We are not responsible for customs delays or courier issues beyond our control.</li>
                  <li>Typographical or technical errors may occur and are subject to correction.</li>
                  <li>Our maximum liability is limited to the purchase amount of the product.</li>
                </ul>
              </div>

              <div class="section">
                <h2>14. Governing Law</h2>
                <p>These Terms are governed by the laws of India. Any disputes will be resolved in the courts of [Patna, India].</p>
              </div>

              <div class="section">
                <h2>15. Changes to Terms</h2>
                <p>Indyastuff reserves the right to update or modify these Terms at any time. The updated version will be posted on this page with a revised effective date.</p>
              </div>

              <div class="section">
                <h2>16. Contact Us</h2>
                <p>If you have any questions or concerns about these Terms, please contact us:</p>
                <p><strong>Indyastuff</strong><br>
                Email: indyastuff21@gmail.com<br>
                Phone: +91 8986235644<br>
                Website: www.indyastuff.com</p>
              </div>

              <div class="footer">
                <p>Last Updated: {{ date('F Y') }}</p>
              </div>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
