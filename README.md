# 🎓 COPO Mapping System

**COPO Mapping System** is a comprehensive **Outcome-Based Education (OBE) Tool** designed to streamline the calculation and mapping of Course Outcomes (CO) to Program Outcomes (PO). It empowers educational institutions to manage faculty courses, assessment data, and attainment levels with precision and ease.

![Project Banner](https://placehold.co/1200x400/2E3440/ECEFF4?text=COPO+Mapping+System)

## ✨ Features

- **📊 Automated Attainment**: Instantly calculate CO/PO attainment levels based on student assessment data.
- **🏫 Faculty Dashboard**: A centralized hub for faculty members to manage their registered courses and track progress.
- **🗺️ Interactive Mapping**: Intuitive interface for mapping individual assessment questions to specific Course Outcomes.
- **📈 Excel Integration**: Seamlessly handle data import/export using advanced spreadsheet libraries.
- **🔒 Privacy Focused**: Built-in data masks to anonymize sensitive personal information for public demonstrations.
- **📱 Responsive Design**: Fully responsive interface built with Bootstrap 5, accessible on any device.

## 🛠️ Tech Stack

- **Backend**: PHP 8.0+ (Native MVC Structure)
- **Frontend**: HTML5, CSS3 (Sass), Bootstrap 5, Vanilla JavaScript
- **Database**: MySQL / MariaDB
- **Libraries**: PHPExcel, PhpSpreadsheet, AOS (Animate On Scroll)
- **Tools**: XAMPP/WAMP for local deployment

## 🚀 Getting Started

Follow these instructions to set up the project on your local machine.

### Prerequisites

- **PHP Environment**: XAMPP, WAMP, or any LAMP stack.
- **MySQL Database**: `facultydb`
- **Web Browser**: Chrome, Firefox, or Edge.

### Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/yourusername/Copo_Project.git
    ```

2.  **Deploy to Server**
    - Move the project folder to your server's root directory (e.g., `C:/xampp/htdocs/`).

3.  **Database Setup**
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Create a new database named `facultydb`.
    - Import the schema file located at: `database/schema.sql`.

4.  **Configure Connection**
    - Check `database/db.php` and `config/config.php`.
    - Default credentials: `root` user, empty password. Update if necessary.

### Running the Application

1.  Start **Apache** and **MySQL** in XAMPP control panel.
2.  Open your browser and navigate to:
    `http://localhost/Copo_Project/public/index.html`

## 📂 Project Structure

```text
Copo_Project/
├── app/                 # Application Logic (Controllers & Models)
│   ├── controllers/     # PHP Scripts for handling requests
│   └── helpers/         # Utility functions
├── config/              # Global Configuration files
├── database/            # Database Connection & Schema
├── docs/                # Documentation & Screenshots
├── private/             # [GITIGNORED] Secure storage for sensitive data
├── public/              # Public-facing files (Views & Assets)
│   ├── assets/          # CSS, JS, Images, Libraries
│   ├── index.html       # Landing Page
│   └── ...              # Dashboard & Module pages
├── vendor/              # External Dependencies (PHPExcel, etc.)
└── README.md            # Project Documentation
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1.  Fork the project
2.  Create your feature branch (`git checkout -b feature/AmazingFeature`)
3.  Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4.  Push to the branch (`git push origin feature/AmazingFeature`)
5.  Open a Pull Request

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.
