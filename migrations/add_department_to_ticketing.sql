-- Migration: add department column to ticketing table
-- Run this in your MySQL console or phpMyAdmin for the BPLO database.
-- It adds a VARCHAR(100) `department` column and sets existing rows to NULL.

ALTER TABLE `ticketing`
  ADD COLUMN `department` VARCHAR(100) NULL AFTER `issue`;

-- Optional: if you want a NOT NULL default
-- ALTER TABLE `ticketing` ADD COLUMN `department` VARCHAR(100) NOT NULL DEFAULT 'unknown' AFTER `issue`;
