TechHaven – Full-Stack E-Commerce Proof of Concept
📌 Project Overview

TechHaven is a full-stack e-commerce proof-of-concept web application developed to demonstrate core front-end and back-end web development skills. The application simulates an online electronics store, allowing users to browse products, view detailed product information, and register or log in to the system. Product data is dynamically retrieved from an external REST API, reflecting modern web development practices.

🎯 Project Objectives

Demonstrate server-side development using PHP

Integrate an external REST API for dynamic content

Implement session-based user authentication

Apply modular design principles

Produce a portfolio-ready academic proof of concept

🛠 Technologies Used
Front-End

HTML5

CSS3

Back-End

PHP

External Services

Fake Store API (Electronics category)

Development Tools

Visual Studio Code

Git & GitHub

⚙️ Key Features

Homepage with featured electronics products

Shop page populated dynamically via an external API

Product detail pages with real-time API data

User registration with automatic login and redirection

Session-based authentication

Reusable header and footer components

Structured navigation and layout

🧱 Project Structure
TECHHAVEN/
│
├── config/
│   └── db_config.php        # Database configuration (future scalability)
│
├── include/
│   ├── header.php           # Navigation and header layout
│   └── footer.php           # Footer layout
│
├── page/
│   ├── about.php            # About page
│   ├── contact.php          # Contact page
│   ├── login.php            # User login
│   ├── register.php         # User registration
│   ├── shop.php             # Electronics product listing (API-driven)
│   └── product-detail.php   # Individual product details (API-driven)
│
├── index.php                # Homepage with featured products
├── style.css                # Global stylesheet

🔗 API Integration

TechHaven integrates the Fake Store REST API to retrieve electronics product data in JSON format. PHP is used server-side to fetch, decode, and render this data dynamically across multiple pages, including the homepage, shop page, and product detail views.

🚀 Running the Project Locally

Install a local server environment such as XAMPP

Place the TECHHAVEN folder inside the htdocs directory

Start Apache

Open a browser and navigate to:

http://localhost/TECHHAVEN/


An active internet connection is required for API functionality.
