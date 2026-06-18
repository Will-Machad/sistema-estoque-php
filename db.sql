create database club;
use club;

create table usuario(
	id int primary key auto_increment,
    nome char (50),
    senha char (50)
);

create table produto(
id int auto_increment primary key,
nome char (50),
quantidade int,
valor decimal (10,2)
);
