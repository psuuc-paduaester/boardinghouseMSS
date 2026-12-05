-- Adds private business-permit storage references and room photo galleries.
-- Fresh installations should import database/schema.sql instead.
ALTER TABLE owners
    ADD COLUMN business_permit VARCHAR(255) NULL AFTER photo;

ALTER TABLE boarding_houses
    ADD COLUMN images JSON NULL AFTER amenities;

ALTER TABLE rooms
    ADD COLUMN images JSON NULL AFTER amenities;
