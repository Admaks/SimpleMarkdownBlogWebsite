create table users
(
    id            int auto_increment comment '用户唯一ID'
        primary key,
    username      varchar(50)                           not null comment '用户名',
    password_hash varchar(255)                          not null comment '密码哈希',
    created_at    timestamp default current_timestamp() not null comment '创建时间',
    updated_at    timestamp default current_timestamp() not null on update current_timestamp() comment '更新时间',
    constraint uk_username
        unique (username)
)
    comment '用户表' collate = utf8mb4_unicode_ci;

create table administrators
(
    uid int not null
        primary key,
    constraint administrators_users_id_fk
        foreign key (uid) references users (id)
            on update cascade on delete cascade
);

create table invitation
(
    invitor int      not null,
    invitee int      null,
    code    char(20) not null,
    primary key (invitor, code),
    constraint invitation_users_id_fk
        foreign key (invitee) references users (id)
            on update cascade on delete cascade,
    constraint invitation_users_id_fk_2
        foreign key (invitor) references users (id)
            on update cascade on delete cascade
);

create table passage
(
    pid         int auto_increment
        primary key,
    uid         int                                   not null,
    content     text                                  not null,
    public      tinyint(1)                            not null,
    create_time timestamp default current_timestamp() not null,
    update_time timestamp default current_timestamp() not null,
    name        varchar(30)                           not null,
    visit_count int       default 0                   not null,
    constraint passage_users_id_fk
        foreign key (uid) references users (id)
);

create table bookmark
(
    pid       int                                   not null,
    uid       int                                   not null,
    mark_time timestamp default current_timestamp() not null,
    primary key (uid, pid),
    constraint bookmark_passage_pid_fk
        foreign key (pid) references passage (pid)
            on update cascade on delete cascade,
    constraint bookmark_users_id_fk
        foreign key (uid) references users (id)
            on update cascade on delete cascade
);

create index idx_created_at
    on users (created_at);

create table users_token
(
    id     bigint       not null
        primary key,
    cookie varchar(255) not null
);

