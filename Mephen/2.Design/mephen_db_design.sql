CREATE DATABASE mephen_db;

CREATE TABLE tbl_mephen_contact (
    id int(11) AUTO_INCREMENT PRIMARY KEY NOT NULL,
    full_name VARCHAR(45) NULL,
    phone_number varchar(14) null,
    email_id varchar(45) null,
	message	varchar(100) null,
	country	varchar(20) null,
	address	varchar(200) null,
	entry_datetime datetime null,
	is_delete_flag	varchar(3) null
);

CREATE TABLE tbl_mephen_subscription (
    id int(11) AUTO_INCREMENT PRIMARY KEY NOT NULL,
    email_id varchar(45) null,
	entry_datetime datetime null,
	is_delete_flag	varchar(3) null
);

commit;