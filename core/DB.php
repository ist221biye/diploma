<?php

namespace core;

class DB
{
    protected $pdo;
    public function  __construct($hostname,$login,$password,$database)
    {
        try {
            $this->pdo = new \PDO(
                "mysql:host={$hostname};dbname={$database};charset=utf8mb4",
                $login,
                $password,
                [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (\PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Service temporarily unavailable. Please try again later.');
        }
    }

    public function SelectValuesAt($table, $fields = "*", $where = null, $limit=null, $offset=null)
    {
        try {
            $fieldsStr = "*";
            if(is_string($fields))
                $fieldsStr = $fields;
            if(is_array($fields))
                $fieldsStr = implode(",", $fields);

            $sql = "SELECT {$fieldsStr} FROM {$table}";

            if(is_array($where) && count($where) > 0) {
                $whereArr = [];
                foreach ($where as $key => $value) {
                    $whereArr [] = "{$key} = ?";
                }
                $whereStr = implode(" AND ", $whereArr);
                $sql .= ' WHERE '.$whereStr;
            }
            else if (is_string($where) && !empty($where)){
                $sql .= ' WHERE '.$where;
            }

            if(!empty($limit)) {
                $sql .= " LIMIT {$limit}";
                if(!empty($offset))
                    $sql .= ", {$offset}";
            }

            $stmt = $this->pdo->prepare($sql);
            if(is_array($where) && count($where) > 0)
                $stmt->execute(array_values($where));
            else
                $stmt->execute();

            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log('DB SelectValuesAt() failed: ' . $e->getMessage() . ' | Table: ' . $table);
            return [];
        }
    }


    public function Run($query, $data=null){
        try {
            $stmt = $this->pdo->prepare($query);
            if(empty($data))
                $stmt->execute();
            else
                $stmt->execute($data);
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log('DB Run() failed: ' . $e->getMessage() . ' | Query: ' . $query);
            return [];
        }
    }

    public function execute($query, $data = null): int
    {
        try {
            $stmt = $this->pdo->prepare($query);
            if (empty($data)) {
                $stmt->execute();
            } else {
                $stmt->execute($data);
            }
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            error_log('DB execute() failed: ' . $e->getMessage() . ' | Query: ' . $query);
            return 0;
        }
    }



    public function SELECT_FROM($table, $fields = "*"){

        $fieldsStr = "*";
        if(is_string($fields))
            $fieldsStr = $fields;
        if(is_array($fields))
            $fieldsStr = implode(",", $fields);

        $sql = "SELECT {$fieldsStr} FROM {$table}";
        return $sql;
    }



    public function WHERE($where = null){
        $sql = "";
        if(is_array($where) && count($where) > 0) {

            $whereArr = [];
            foreach ($where as $key => $value) {
                $whereArr [] = "{$key} = ?";
            }
            $whereStr = implode(" AND ", $whereArr);
            $sql = ' WHERE '.$whereStr;
        }
        else if (is_string($where) && !empty($where)){
            $sql = ' WHERE '.$where;
        }

        return $sql;
    }


    /** Приймає ["orderBy" => "ASC"] or["orderBy" => "ASC"]
     * @param $orderBy
     * @return void
     */
    public function ORDERBY($orderBy = null){
        $sql = "";
        if(is_array($orderBy))
        {
            $orderByParts = [];
            foreach ($orderBy as $key => $value) {
                $orderByParts [] = "{$key} {$value}";
            }
            $sql .= " ORDER BY ".implode(", ", $orderByParts);
        }
        return $sql;
    }

    public function LIMIT($limit=null, $offset=null){
        $sql = "";
        if(!empty($limit))
        {
            $sql .= " LIMIT {$limit}";

            if(!empty($offset))
                $sql .= ", {$offset}";
        }

        return $sql;
    }



    public function insert($tableName, $newRowArray) {
        try {
            $conditions = [];
            foreach ($newRowArray as $key => $value) {
                $conditions[] = "{$key} = :{$key}";
            }
            $conditionsString = implode(' AND ', $conditions);

            $query = $this->pdo->prepare("SELECT COUNT(*) FROM {$tableName} WHERE {$conditionsString}");
            $query->execute($newRowArray);
            $existingRow = $query->fetchColumn();

            if ($existingRow > 0) {
                // Record already exists, skip insert
                return;
            }

            $fieldsArray = array_keys($newRowArray);
            $fieldsListString = implode(', ', $fieldsArray);
            $paramsArray = [];
            foreach ($newRowArray as $key => $value) {
                $paramsArray[":{$key}"] = $value;
            }
            $paramsListString = implode(', ', array_keys($paramsArray));

            $res = $this->pdo->prepare("INSERT INTO {$tableName} ($fieldsListString) VALUES($paramsListString)");
            $res->execute($paramsArray);
        } catch (\PDOException $e) {
            error_log('DB insert() failed: ' . $e->getMessage());
        }
    }



    public function DELETE($table, $where){
        try {
            $sql = "DELETE FROM {$table} ";
            $sql .= $this->WHERE($where);

            if(is_string($where))
                return $this->Run($sql);
            else if(is_array($where))
                return $this->Run($sql, array_values($where));
        } catch (\PDOException $e) {
            error_log('DB DELETE() failed: ' . $e->getMessage());
            return [];
        }
    }




    public function UPDATE($tableName, $newValuesArray, $conditionArray) {
        try {
            $setParts    = [];
            $paramsArray = [];
            foreach($newValuesArray as $key => $value) {
                $setParts[]                = "{$key} = :set{$key}";
                $paramsArray[":set{$key}"] = $value;
            }
            $setPartString = implode(',', $setParts);

            $whereParts = [];
            foreach($conditionArray as $key => $value) {
                $whereParts[]                  = "{$key} = :where{$key}";
                $paramsArray[":where{$key}"]   = $value;
            }
            $wherePartString = "WHERE ".implode(' AND ', $whereParts);
            $res = $this->pdo->prepare("UPDATE {$tableName} SET {$setPartString} {$wherePartString}");
            $res->execute($paramsArray);
        } catch (\PDOException $e) {
            error_log('DB UPDATE() failed: ' . $e->getMessage());
        }
    }
}