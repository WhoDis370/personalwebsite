CREATE TABLE `users` (
  `id` INT(11) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `signup_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP()
); ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `users` (`id`, `email`, `name`, `password`) VALUES
(1, 'adminytheadmin@example.com', 'Admin The Admin', '202cb962ac59075b964b07152d234b70');
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),

ALTER TABLE `users`
  MODIFY `id` INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;