<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://ik.imagekit.io/ibnamril/readme%20banner.png" alt="Ruang Serumpun Banner"></a></p>

# Ruang Serumpun Superweb
### Exploring the Shared Heritage of Nusantara

*A digital platform for discovering, documenting, and preserving the historical, cultural, linguistic, and intellectual heritage of the Nusantara region.*

[![Status](https://img.shields.io/badge/Status-In%20Development-fde401?style=flat-square&labelColor=1b242d)](https://github.com)
[![Framework](https://img.shields.io/badge/Framework-Laravel-F05340?style=flat-square)](https://laravel.com)
[![Focus](https://img.shields.io/badge/Focus-Nusantara%20Heritage-323a42?style=flat-square)](#overview)

[Overview](#overview) · [Features](#features) · [Technology Stack](#technology-stack) · [Installation](#installation) · [Roadmap](#roadmap) · [Project Vision](#project-vision)

---

## Overview

**Serumpun** is an independent web development project that brings the history, cultures, languages, and philosophies of the Nusantara region into one accessible, interconnected digital platform.

Covering **Indonesia, Malaysia, Singapore, Brunei Darussalam, and parts of Southern Thailand**, Serumpun explores the deep historical and cultural threads shared across the diverse communities of the Malay Archipelago.

Designed as a modern **digital encyclopedia** with an editorial sensibility, the platform enables visitors to read historical narratives, trace the origins of regional polities (*Riwayat Negeri*), discover living traditions, explore indigenous wisdom, and understand how communities across Nusantara relate to one another.

### Project Objectives

- **Preserve Knowledge** — Document historical, linguistic, and cultural knowledge in an organized, credible, and accessible digital format.
- **Explore Connections** — Highlight the shared roots, historical exchanges, and linguistic affinities connecting Nusantara communities.
- **Encourage Learning** — Present complex historical and cultural topics through engaging, readable editorial storytelling.
- **Build a Community** — Foster a collaborative space where enthusiasts, researchers, and writers can share insights and contribute to cultural documentation.

---

## Features

Serumpun is organized around seven interconnected knowledge pillars:

1. **History (*Sejarah*)**  
   Explore overarching historical narratives, maritime networks, civilizations, and pivotal events that shaped Nusantara.
2. **Regional History (*Riwayat Negeri*)**  
   Discover the historical profiles, genealogies, and territorial histories of kingdoms, sultanates, and regional states across the region.
3. **Culture (*Budaya*)**  
   Learn about traditional customs, arts, architecture, attire, and the rich cultural expressions of Nusantara communities.
4. **Philosophy (*Falsafah*)**  
   Explore indigenous wisdom, proverbs, worldview systems, and traditional values that guide local identities.
5. **Languages (*Bahasa*)**  
   Examine linguistic diversity, shared vocabulary, classical scripts, and historical connections between regional languages.
6. **Historical Figures (*Tokoh*)**  
   Read biographical profiles of notable rulers, scholars, navigators, and cultural figures along with their contributions to the region.
7. **Community (*Komunitas*)**  
   A participatory space for members to discuss, share knowledge, and contribute historical and cultural articles.

---

## Technology Stack

<a href="https://skillicons.dev">
    <img src="https://skillicons.dev/icons?i=vscode,html,css,js,svg,tailwind,laravel,php,mysql&theme=dark" />
  </a>

| Technology | Role & Purpose |
| :--- | :--- |
| **VS Code** | Code editor used primarily to develop this project |
| **PHP** | Server-side application logic and backend processing |
| **Laravel** | Core web application framework, routing, and MVC architecture |
| **HTML5** | Semantic page structure and accessible content markup |
| **CSS and Tailwind CSS** | Editorial styling, typography, and responsive grid layouts |
| **JavaScript** | Interactive timelines, navigation controls, and dynamic UI components |
| **SVG** | Drawn on Inkscape as icon and map assets |
| **MySQL** | Relational database for articles, regional entities, and user data *(planned)* |

---

## Development Highlights

The engineering and design of Serumpun focus on balancing editorial depth with clean web architecture:

- **Historical Editorial Interface** — Crafting a structured, readable layout inspired by archival publications, visual encyclopedias, and modern cartography.
- **Interconnected Content Architecture** — Organizing historical narratives, regional profiles, and timelines so related topics link naturally.
- **Modular Blade Components** — Building reusable UI components for article cards, regional spotlights, and interactive timelines.
- **Responsive & Accessible Layouts** — Ensuring comfortable long-form reading across desktop and mobile viewports.
- **Scalable Backend Readiness** — Structuring views and routes to transition smoothly into full MySQL database integration and community authorship.

---

## Screenshots

> *Visual previews of the homepage, Riwayat Negeri spotlight, and interactive timeline will be added as UI development progresses.*

<!-- Uncomment and update paths once screenshots are available:
![Homepage Preview](screenshots/homepage.png)
-->

---

## Installation

Follow these steps to run **Serumpun** in your local development environment.

### Prerequisites

Ensure your machine has the following installed:

- **PHP 8.5.x**
- **Composer 2.x**
- **Node.js & npm**
- **MySQL** (optional during frontend-only development)

### Local Setup

1. **Clone the repository** and enter the project directory:
   ```bash
   git clone https://github.com/roticanaieater/ruang-serumpun
   cd ruang-serumpun
   ```

2. **Install PHP and frontend dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Set up your environment configuration:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database settings** *(optional at current stage)*:  
   Update the `DB_*` variables inside your `.env` file when database features are active, then run migrations if applicable:
   ```bash
   php artisan migrate
   ```

5. **Run the local development servers:**  
   Start the Laravel server in your primary terminal:
   ```bash
   php artisan serve
   ```
   In a separate terminal window, compile frontend assets:
   ```bash
   npm run dev
   ```

6. Open the local URL shown in your terminal (typically `http://127.0.0.1:8000`) in your browser.

---

## Development Status & Roadmap

**Current Status:** `In Development` — Focusing on core homepage sections, editorial presentation, and interactive historical exploration.

- [x] Initial project concept, content taxonomy, and editorial direction
- [x] Core Laravel project setup and foundational layout architecture
- [ ] Complete main homepage sections (*Sejarah*, *Riwayat Negeri*, and *Linimasa*)
- [ ] Build dedicated category and article reading views
- [ ] Integrate MySQL database schema and content management models
- [ ] Implement user authentication and member profiles
- [ ] Develop community article submission and editorial review workflows
- [ ] Build an administrative dashboard for content curation
- [ ] Introduce interactive regional exploration maps and advanced search

---

## Project Vision

Nusantara is home to diverse communities bound by centuries of shared history, maritime exchange, overlapping languages, and kindred philosophies.

**Serumpun** exists to make these connections visible, approachable, and engaging. By bringing historical and cultural knowledge together in one cohesive digital space, the project invites readers to look beyond modern borders and appreciate the enduring heritage shared across the region.

> *Explore our shared heritage. Preserve our stories. Understand our connections.*

---

## Contributing & License

Serumpun is currently developed as an independent initiative focused on web engineering, digital knowledge documentation, and Nusantara cultural preservation. Contributions, historical references, and constructive feedback will be welcomed as the community features open up.

*License details to be determined.*
