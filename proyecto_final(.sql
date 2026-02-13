create table "HR"."USERS" (
   "ID"          number
      generated always as identity minvalue 1 maxvalue 9999999999999999999999999999 increment by 1 start with 1 cache 20 noorder
      nocycle nokeep noscale
   not null enable,
   "NAME"        varchar2(255 byte) not null enable,
   "SURNAMES"    varchar2(255 byte) not null enable,
   "EMAIL"       varchar2(255 byte) not null enable,
   "PASSWORD"    varchar2(255 byte) not null enable,
   "ROLE"        varchar2(20 byte),
   "IMAGE"       varchar2(255 byte),
   "CUSTOMER_ID" varchar2(255 byte)
)
segment creation immediate
pctfree 10
pctused 40
initrans 1
maxtrans 255 nocompress
logging
   storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups 1 buffer_pool
   default flash_cache default cell_flash_cache default )
tablespace "USERS";
alter table "HR"."USERS"
   add constraint "PK_USER"
      primary key ( "ID" )
         using index pctfree 10 initrans 2 maxtrans 255 compute statistics
            storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups
            1 buffer_pool default flash_cache default cell_flash_cache default )
         tablespace "USERS" enable;
alter table "HR"."USERS"
   add constraint "UQ_EMAIL"
      unique ( "EMAIL" )
         using index pctfree 10 initrans 2 maxtrans 255 compute statistics
            storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups
            1 buffer_pool default flash_cache default cell_flash_cache default )
         tablespace "USERS" enable;

create table "HR"."ADDRESSES" (
   "ID"           number
      generated always as identity minvalue 1 maxvalue 9999999999999999999999999999 increment by 1 start with 1 cache 20 noorder
      nocycle nokeep noscale
   not null enable,
   "USER_ID"      number not null enable,
   "COUNTRY"      varchar2(100 byte),
   "PROVINCE"     varchar2(100 byte),
   "POPULATION"   varchar2(100 byte),
   "ZIP_CODE"     varchar2(10 byte),
   "LOCALITY"     varchar2(100 byte),
   "HOUSE_NUMBER" char(4 byte)
)
segment creation immediate
pctfree 10
pctused 40
initrans 1
maxtrans 255 nocompress
logging
   storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups 1 buffer_pool
   default flash_cache default cell_flash_cache default )
tablespace "USERS";
alter table "HR"."ADDRESSES"
   add constraint "CHK_ZIP_CODE" check ( regexp_like ( zip_code,
                                                       '^[A-Za-z0-9-]{5,10}$' ) ) enable;
alter table "HR"."ADDRESSES"
   add constraint "PK_ADDRESSES"
      primary key ( "ID" )
         using index pctfree 10 initrans 2 maxtrans 255 compute statistics
            storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups
            1 buffer_pool default flash_cache default cell_flash_cache default )
         tablespace "USERS" enable;
alter table "HR"."ADDRESSES"
   add constraint "FK_USER_ID"
      foreign key ( "USER_ID" )
         references "HR"."USERS" ( "ID" )
            on delete cascade
      enable;

create table "HR"."PRODUCTS" (
   "ID"            number
      generated always as identity minvalue 1 maxvalue 9999999999999999999999999999 increment by 1 start with 1 cache 20 noorder
      nocycle nokeep noscale
   not null enable,
   "USER_ID"       number,
   "NAME"          varchar2(255 byte) not null enable,
   "QUANTITY"      number not null enable,
   "PRODUCT_IMAGE" varchar2(255 byte)
)
segment creation immediate
pctfree 10
pctused 40
initrans 1
maxtrans 255 nocompress
logging
   storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups 1 buffer_pool
   default flash_cache default cell_flash_cache default )
tablespace "USERS";
alter table "HR"."PRODUCTS"
   add constraint "PK_PRODUCTS"
      primary key ( "ID" )
         using index pctfree 10 initrans 2 maxtrans 255 compute statistics
            storage ( initial 65536 next 1048576 minextents 1 maxextents 2147483645 pctincrease 0 freelists 1 freelist groups
            1 buffer_pool default flash_cache default cell_flash_cache default )
         tablespace "USERS" enable;
alter table "HR"."PRODUCTS"
   add constraint "FK_PRODUCT"
      foreign key ( "USER_ID" )
         references "HR"."USERS" ( "ID" )
            on delete set null
      enable;