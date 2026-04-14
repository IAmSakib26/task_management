# task_management
# 📌 Project Management System

## 📖 Overview

This project is a simple **Project Management System** built with authentication and role-based access. It allows users to register as either a **Project Manager** or an **Employee**, and interact with projects and tasks based on their role.

---

## 🔐 Authentication Flow

1. Users must **register** by selecting a role:

   * Project Manager
   * Employee
2. After registration, users can **log in** using their credentials.
3. Upon successful login, users are redirected to the **Dashboard**.

---

## 👥 User Roles & Permissions

### 🧑‍💼 Project Manager

* Can create and manage **projects**
* Can **assign employees** to projects
* Can view **all tasks** related to their projects
* Dashboard shows:

  * Total Projects
  * Completed Tasks
  * In Progress Tasks
  * Pending Tasks
* Can view tasks submitted by team members
* Can only update/delete tasks **created by themselves**

---

### 👨‍💻 Employee

* Can view only **assigned tasks**
* Can **update or delete** their own tasks
* Cannot access project creation or management
* Dashboard shows:

  * Task counts based on **their own assignments and submissions**
* Has restricted navigation (no access to project section)

---

## 📊 Dashboard Features

After login, users see a dashboard with **4 summary cards**:

* Total Items (Projects or Tasks depending on role)
* Completed Tasks
* In Progress Tasks
* Pending Tasks

> The data displayed is **role-based**:

* Project Managers see data across their projects
* Employees see only their personal task data

---

## 🧭 Navigation Menu

### Project Manager Navigation

* Dashboard
* Tasks
* Projects
* Logout

### Employee Navigation

* Dashboard
* Tasks
* Logout

---

## 📋 Task Management

### Employees:

* Can view **only their own tasks**
* Can:

  * Update tasks
  * Delete tasks

### Project Managers:

* Can view **all tasks** within their projects
* Includes both:

  * Their own tasks
  * Team members’ tasks
* Cannot modify tasks that are **not created by them**

---

## 📁 Project Management

* Only **Project Managers** can:

  * Create new projects
  * Assign employees to projects

---

## 🔄 Workflow Summary

1. User registers (select role)
2. User logs in
3. Redirect to dashboard
4. Role-based access is applied:

   * Project Manager → full access
   * Employee → limited access
5. Tasks and projects are managed based on permissions

---

## ✅ Key Features

* Role-based authentication
* Project and task management
* Dynamic dashboard statistics
* Access control for actions (create, update, delete)
* Clean separation between manager and employee capabilities

---

## 🚀 Future Improvements (Optional Ideas)

* Add task comments or discussions
* Email notifications for assignments
* File attachments for tasks
* Role-based middleware optimization
* UI/UX enhancements

---

## 🛠️ Tech Stack (Example)

* Backend: Laravel
* Frontend: Blade / HTML / CSS / JavaScript
* Database: MySQL

---

## 📌 Conclusion

This system provides a structured way to manage projects and tasks with clear role separation. It ensures that **Project Managers control the workflow**, while **Employees focus on task execution**, making collaboration organized and efficient.
