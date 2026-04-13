-- 1. Создание схемы (базы данных) с именем = 331
CREATE SCHEMA IF NOT EXISTS `331`   -- замените 4217 на свою группу
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

-- 2. Переключение на схему (дальнейшие таблицы создаются в ней)
USE `331`;

-- 3. Таблица студентов
CREATE TABLE `students` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `last_name` VARCHAR(50) NOT NULL,
    `first_name` VARCHAR(50) NOT NULL,
    `group_name` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 4. Таблица курсов
CREATE TABLE `courses` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `credits` TINYINT NOT NULL DEFAULT 3,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 5. Связующая таблица «записи на курсы»
CREATE TABLE `enrollments` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `student_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `enrollment_date` DATE NOT NULL,
    `grade` DECIMAL(5,2) NULL,
    PRIMARY KEY (`id`),
    INDEX `fk_enrollments_students_idx` (`student_id` ASC),
    INDEX `fk_enrollments_courses_idx` (`course_id` ASC),
    CONSTRAINT `fk_enrollments_students`
        FOREIGN KEY (`student_id`)
        REFERENCES `students` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `fk_enrollments_courses`
        FOREIGN KEY (`course_id`)
        REFERENCES `courses` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;