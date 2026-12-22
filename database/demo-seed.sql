USE paudin_db;
INSERT INTO users(id,school_id,name,email,password,role,phone) VALUES
(1,NULL,'Super Admin PAUDIN','superadmin@paudin.test','$2y$12$eu1D0TnSiDvKVgu4VW6kkO9WlreZoYSHN5K3Jc92wyFPjqhkpUmfm','superadmin',NULL),
(2,1,'Admin TK Melati','admin@melati.test','$2y$12$eu1D0TnSiDvKVgu4VW6kkO9WlreZoYSHN5K3Jc92wyFPjqhkpUmfm','admin','081234567890'),
(3,NULL,'Orang Tua Demo','orangtua@test.test','$2y$12$eu1D0TnSiDvKVgu4VW6kkO9WlreZoYSHN5K3Jc92wyFPjqhkpUmfm','parent','081234567891');
INSERT INTO classes(id,school_id,class_name,capacity) VALUES(1,1,'TK A',20),(2,1,'TK B',20);
INSERT INTO admission_periods(id,school_id,period_name,start_date,end_date,status) VALUES(1,1,'Tahun Ajaran 2027/2028','2026-01-01','2027-12-31','open');
