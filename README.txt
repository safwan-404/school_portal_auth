WE Student Portal - Authentication & Role-Based Access Control
==============================================================

الملفات الجديدة (حطها جوه C:\xampp\htdocs\school_portal):
  config.php
  auth_check.php
  register.php
  login.php
  logout.php
  nav.php

خطوات التشغيل:
  1. افتح phpMyAdmin ونفّذ database.sql (بيعمل جدول users لو مش موجود).
  2. لو الجدول موجود بالفعل، تأكد إنه فيه الأعمدة: id, username, password, role.
  3. انسخ الملفات الستة جوه مجلد المشروع (nav.php بيستبدل القديم).
  4. طبّق التعديلين اللي في PATCH_index.php.txt و PATCH_student.php.txt.
  5. افتح http://localhost/school_portal/register.php واعمل حساب admin وحساب student.
  6. جرّب تشيك ليست التست في ملف التاسك.

ملاحظات:
  - الباسورد بيتخزن مشفّر بـ password_hash، وبيتأكد بـ password_verify.
  - الجلسة بتتحفظ في $_SESSION: user_id, username, role.
  - admin بيروح index.php، وstudent بيروح student.php، وأي حد مش داخل بيروح login.php.
