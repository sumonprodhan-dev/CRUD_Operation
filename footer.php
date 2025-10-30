<!-- Footer Section -->
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-logo">
      <h2>MyWebsite</h2>
      <p>Building modern web experiences</p>
    </div>

    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>

    <div class="footer-social">
      <h4>Follow Us</h4>
      <div class="social-icons">
        <a href="#"><img src="https://img.icons8.com/ios-glyphs/30/ffffff/facebook-new.png"/></a>
        <a href="#"><img src="https://img.icons8.com/ios-glyphs/30/ffffff/twitter.png"/></a>
        <a href="#"><img src="https://img.icons8.com/ios-glyphs/30/ffffff/instagram-new.png"/></a>
        <a href="#"><img src="https://img.icons8.com/ios-glyphs/30/ffffff/linkedin.png"/></a>
      </div>
    </div>

    <div class="footer-newsletter">
      <h4>Subscribe</h4>
      <form>
        <input type="email" placeholder="Enter your email" required>
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 MyWebsite. All rights reserved.</p>
  </div>
</footer>

<style>
  .site-footer {
    background: #1e293b;
    color: #fff;
    padding: 40px 20px 20px 20px;
    font-family: 'Poppins', sans-serif;
  }

  .footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .footer-logo h2 {
    font-size: 24px;
    margin-bottom: 5px;
  }
  .footer-logo p {
    font-size: 14px;
    color: #cbd5e1;
  }

  .footer-links h4,
  .footer-social h4,
  .footer-newsletter h4 {
    margin-bottom: 10px;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .footer-links ul {
    list-style: none;
    padding: 0;
  }
  .footer-links ul li {
    margin-bottom: 8px;
  }
  .footer-links ul li a {
    text-decoration: none;
    color: #cbd5e1;
    transition: color 0.3s;
  }
  .footer-links ul li a:hover {
    color: #2563eb;
  }

  .footer-social .social-icons a {
    display: inline-block;
    margin-right: 10px;
    transition: transform 0.3s;
  }
  .footer-social .social-icons a:hover {
    transform: scale(1.2);
  }
  .footer-social .social-icons img {
    width: 30px;
    height: 30px;
    filter: invert(1);
  }

  .footer-newsletter form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  .footer-newsletter input[type="email"] {
    padding: 8px 10px;
    border: none;
    border-radius: 5px;
    flex: 1;
  }
  .footer-newsletter button {
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    background: #2563eb;
    color: white;
    cursor: pointer;
    transition: background 0.3s;
  }
  .footer-newsletter button:hover {
    background: #1e40af;
  }

  .footer-bottom {
    text-align: center;
    margin-top: 30px;
    font-size: 13px;
    color: #94a3b8;
  }

  @media (max-width:768px) {
    .footer-container {
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
  }
  @media (max-width:480px) {
    .footer-container {
      grid-template-columns: 1fr;
      text-align: center;
    }
    .footer-newsletter form {
      flex-direction: column;
    }
    .footer-newsletter input[type="email"] {
      width: 100%;
    }
  }
</style>
