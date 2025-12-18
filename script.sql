-- Laura's Script File to set everything up for assignment 2

-- create the assignment 2 database
SHOW DATABASES;
DROP DATABASE IF EXISTS assign2db ;
CREATE DATABASE assign2db;
USE assign2db;

-- create the tables
SHOW TABLES;
CREATE TABLE product (prodID CHAR(2) NOT NULL, description VARCHAR(30), cost DEC(6,2), quantityonhand INT, PRIMARY KEY (prodID));
CREATE TABLE agent (agentID CHAR(2) NOT NULL,firstname VARCHAR(10),lastname VARCHAR(10),city VARCHAR(15),commission INT,PRIMARY KEY (agentID));
CREATE TABLE customer (cusID CHAR(2) NOT NULL, firstname VARCHAR(10), lastname VARCHAR(10), city VARCHAR(15), phonenumber CHAR(10), agentID CHAR(2), PRIMARY KEY (cusID), FOREIGN KEY (agentID) REFERENCES agent(agentID) ON DELETE RESTRICT);
CREATE TABLE purchases (cusID CHAR(2) NOT NULL, prodID CHAR(2) NOT NULL, quantity int, PRIMARY KEY (cusID, prodID), FOREIGN KEY (prodID) REFERENCES product(prodID), FOREIGN KEY (cusID) REFERENCES customer(cusID));
SHOW TABLES;


-- insert some data
-- insert products
INSERT INTO product(prodID,description,cost,quantityonhand) VALUES ('66','Elbow pads', 14.25, 120),('12','Socks',2.00,100),('99','Helmet',29.00,30), ('88','Roller Blades',75.00,89), ('78','Knee Pads',12.15,70), ('11','Bike',150.00,200),('51','Hockey Stick', 22.00, 100), ('44','Kids pads for wrists',9.99,100);

INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('01', 'Gloves', 10.00, 50);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('02', 'Water Bottle', 5.00, 200);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('03', 'Tennis Racket', 30.00, 40);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('04', 'Baseball Bat', 25.00, 60);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('05', 'Soccer Ball', 15.00, 80);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('06', 'Basketball', 20.00, 70);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('07', 'Golf Club', 50.00, 30);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('08', 'Skateboard', 45.00, 25);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('09', 'Surfboard', 100.00, 10);
INSERT INTO product(prodID, description, cost, quantityonhand) VALUES ('10', 'Snowboard', 120.00, 15);


-- insert agent data

INSERT INTO agent VALUES ('99','Hugh','Grant','Springfield',16), ('22','Courtney','Cox','Springfield',25), ('66','Rosie','ODonnell','New York',100), ('33','David','Letterman','Bedrock',100), ('11','Regis','Philbin','Boston',33), ('12','Rosie','Cox','Ottawa',50), ('19','Laura','Reid', 'Londons',20); 

INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('01', 'John', 'Doe', 'Toronto', 10);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('02', 'Jane', 'Smith', 'Vancouver', 20);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('03', 'Emily', 'Jones', 'Montreal', 30);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('04', 'Michael', 'Brown', 'Calgary', 40);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('05', 'Sarah', 'Davis', 'Edmonton', 50);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('06', 'David', 'Wilson', 'Winnipeg', 60);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('07', 'Laura', 'Taylor', 'Halifax', 70);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('08', 'James', 'Anderson', 'Victoria', 80);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('09', 'Linda', 'Thomas', 'Quebec City', 90);
INSERT INTO agent(agentID, firstname, lastname, city, commission) VALUES ('10', 'Robert', 'Jackson', 'Saskatoon', 100);



-- insert customer data

INSERT INTO customer VALUES ('21','Homer','Simpson','Springfield','9056868956','99'), ('31','Sideshow','Bob','Springfield','5196865555','66'), ('12','Monty','Burns','Springfield','5197890000','99'), ('15','Fred','Flintstone','Bedrock','5187772345','11'), ('13','Super','Man','Kypto','4168881234','33'), ('10','Barney','Rubble','Bedrock','5197771234','11'),('14','Peter','Griffens','Providence','9059874567','99'); 

INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('01','Alice','Johnson','Toronto','4161234567','01');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('02','Bob','Williams','Vancouver','6041234567','04');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('03','Charlie','Miller','Montreal','5141234567','04');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('04','Xie','Zhong','Halifax','4031234567','04');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('05','Eve','Moore','Edmonton','7801234567','10');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('06','Frank','Taylor','Winnipeg','2041234567','10');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('07','Grace','Anderson','Halifax','9021234567','10');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('08','Hank','Thomas','Victoria','2501234567','08');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('09','Ivy','Jackson','Quebec City','4181234567','10');
INSERT INTO customer(cusID, firstname, lastname, city, phonenumber, agentID) VALUES ('10','Sajan','Singh','Halifax','3061234567','10');


-- insert purchase data

INSERT INTO purchases VALUES ('21', '99', 20);
INSERT INTO purchases VALUES ('21', '12', 14);
INSERT INTO purchases VALUES ('21', '66', 10);
INSERT INTO purchases VALUES ('31', '99', 1);
INSERT INTO purchases VALUES ('31', '12', 2);
INSERT INTO purchases VALUES ('31', '78', 4);
INSERT INTO purchases VALUES ('31', '66', 2);
INSERT INTO purchases VALUES ('15', '66', 2);
INSERT INTO purchases VALUES ('15', '78', 2);
INSERT INTO purchases VALUES ('14', '66', 19);

INSERT INTO purchases(cusID, prodID, quantity) VALUES ('10', '02', 15);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('10', '10', 15);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('10', '04', 18);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('04', '06', 10);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('04', '01', 13);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('04', '07', 12);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('04', '08', 14);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('08', '09', 11);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('08', '03', 17);
INSERT INTO purchases(cusID, prodID, quantity) VALUES ('10', '05', 16);





-- check the tables

SELECT * FROM product;
SELECT * FROM agent;
SELECT * FROM customer;
SELECT * FROM purchases;



