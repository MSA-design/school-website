<?php

class Conect
{
    private const host_name = "localhost";
    private const user_name = "root";
    private const password = "";
    private const db = "school_mangment";
    private $conn;

    public function __construct()
    {
        $this->conn = mysqli_connect(self::host_name, self::user_name, self::password, self::db);
    }
    public function insert(array $post, string $table_name): bool
    {
        foreach ($post as $key => $value) {
            $values[] = "'".$value."'";
            $keys[] = $key;
        }

        $colmstring = implode(',', $keys);
        $valuestring = implode(',', $values);
        if ($this->conn->query("INSERT INTO $table_name ($colmstring) VALUES ($valuestring)")) {
            return true;
        }
        return false;

    }



    public function select($table_name)
    {
        $s = "SELECT * from $table_name";
        $rows = $this->conn->query($s);
        if ($rows->num_rows > 0) {
            $data = $rows->fetch_all(MYSQLI_ASSOC);
            // print"<pre>";
            // var_dump($data);
            // exit;
            return $data;
        }
        return[];


    }


    public function update(array $post, string $table_name, $id): bool
    {
        $field_value = [];
        foreach ($post as $key => $value) {
            $field_value[] = "$key = '$value'";

        }
        $field_value_string = implode(',', $field_value);
        $s = "UPDATE $table_name set  $field_value_string where id=$id";
        if ($this->conn->query($s)) {
            return true;
        }
        return false;

    }

    public function select_one($table_name, $id): array
    {
        $s = "select * from $table_name where id = $id ";


        $row = $this->conn->query($s);
        if ($row->num_rows > 0) {

            $data = $row->fetch_assoc();
            return $data;
        }
        return [];

    }

    public function login(string $user_name, string $password): array
    {
        $s = "SELECT * FROM users where user_name='$user_name' and password='$password'";
        $row = $this->conn->query($s);
        if ($row->num_rows > 0) {
            $data = $row->fetch_assoc();
            return $data;
        }
        return[];
    }


    public function delete(string $table_name, $id): bool
    {
        $s = "DELETE FROM $table_name WHERE id=$id";
        if ($this->conn->query($s)) {
            return true;
        }
        return false;
    }
    public function select_two($table_name, $id)
    {
        $s = "SELECT teacher_id FROM $table_name WHERE class_id = $id";
        $rows = $this->conn->query($s);

        $data = [];
        if ($rows->num_rows > 0) {
            while ($row = $rows->fetch_assoc()) {
                $data[] = $row['teacher_id'];
            }
        }

        return $data;
    }

}
