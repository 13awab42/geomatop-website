# GEOMATOP — Corporate Website & Content Management System

**A complete corporate website designed and developed for Geomatop, a geospatial engineering company based in the Comoros.**

🌐 **Live Website:** https://geomatop.com

## About the Project

Geomatop is a web platform developed to establish and strengthen the company's online presence, showcase its expertise, and facilitate communication with potential clients and partners.

The company operates in the field of geospatial engineering, including cartography, topography, Geographic Information Systems (GIS), and spatial analysis.

The platform combines a public-facing corporate website with a custom administration system (CMS), allowing authorized administrators to manage website content independently.

**This project was entirely designed, developed, and deployed by me.**

## Project Objectives

- Build a professional online presence for a geospatial engineering company.
- Present the company's services, expertise, and completed projects.
- Provide a dynamic platform for publishing articles and company news.
- Facilitate communication between the company and potential clients.
- Develop an administration interface for managing website content without directly modifying source code.

## Main Features

### 1. Public Website

- Dynamic homepage presenting the company and its expertise.
- Services catalog with individual service detail pages.
- Portfolio of projects and professional achievements.
- News and articles section with pagination.
- Individual article pages.
- Contact form for customer inquiries.
- Newsletter subscription system.
- Responsive interface for different screen sizes.
- XML sitemap for search engine indexing.

### 2. Administration Dashboard

A custom administration panel was developed to simplify website management.

**Content Management**
- Create, edit, publish, and delete services.
- Manage projects and company achievements.
- Publish and manage articles.
- Manage customer testimonials.
- Dynamically edit website page content.

**Media Management**
- Centralized media library.
- Upload and organize images.
- Associate media with services, projects, articles, and page sections.
- Manage primary images and alternative text.

**Communication Management**
- View and manage contact messages.
- Track unread messages.
- Manage newsletter subscribers.
- Export newsletter subscriber data.

**Administration**
- Authentication-protected administration routes.
- Dashboard with content statistics.
- User profile management.

## Technical Architecture

The application follows Laravel's MVC architecture, with a clear separation between models, controllers, views, and business logic.

The content management system uses a dynamic page-content model, allowing administrators to update different sections of the website without changing Blade templates.

The media system uses polymorphic Eloquent relationships to associate uploaded files with different content types, avoiding unnecessary duplication of media-management logic.

### Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend development |
| Laravel 12 | Web application framework |
| Livewire 4 | Interactive components |
| Blade | Server-side templating |
| Tailwind CSS | Interface styling |
| JavaScript | Frontend interactions |
| Alpine.js | Lightweight frontend reactivity |
| MySQL / MariaDB | Relational database |
| Eloquent ORM | Database management |
| Vite | Frontend asset compilation |

## Deployment

The website is deployed and publicly accessible through **Hostinger**.

Production deployment involved:
- Server configuration.
- Environment configuration.
- Database configuration.
- Laravel application deployment.
- Frontend asset compilation.
- Production storage and permissions configuration.

**Production URL:** https://geomatop.com

## My Responsibilities

I independently handled the development of this project, including:

- Application structure and technical design.
- Backend development with Laravel.
- Frontend integration and responsive interfaces.
- Database design and management.
- Development of the custom administration dashboard.
- Dynamic content and media management.
- Contact and newsletter functionality.
- Production deployment on Hostinger.

## Project Status

**Completed and deployed.**

The website is online and accessible.

## Developer

**Awabou Madi**

- GitHub: https://github.com/13awab42
- Website: https://geomatop.com

---

*This project demonstrates practical experience in full-stack web development, database design, content management systems, and production deployment.*
