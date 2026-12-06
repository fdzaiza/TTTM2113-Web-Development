<?php
 
class ProductModel {
    private $db;
 
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ all records
    public function readAll() {
        $sql = "SELECT * FROM tbl_products_a223306 ORDER BY fld_product_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

        // CREATE a new record
    public function create($data) {
        $sql = "INSERT INTO tbl_products_a223306
                (fld_product_num, fld_product_name, fld_product_price,
                fld_product_category, fld_product_weight_capacity,
                fld_product_quantity, fld_product_image)
                VALUES
                (:product_num, :product_name, :product_price,
                :product_category, :product_weight_capacity,
                :product_quantity, :product_image)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':product_num',             $data['product_num'],             PDO::PARAM_STR);
        $stmt->bindValue(':product_name',            $data['product_name'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_price',           $data['product_price']);
        $stmt->bindValue(':product_category',        $data['product_category'],        PDO::PARAM_STR);
        $stmt->bindValue(':product_weight_capacity', $data['product_weight_capacity'], PDO::PARAM_STR);
        $stmt->bindValue(':product_quantity',        $data['product_quantity'],        PDO::PARAM_INT);
        $stmt->bindValue(':product_image',           $data['product_image'] ?? '',     PDO::PARAM_STR);

        return $stmt->execute();
    }

    // READ a single record by ID
    public function readById($id) {
        $sql = "SELECT * FROM tbl_products_a223306 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }

    // UPDATE a record
    public function update($data) {
        $sql = "UPDATE tbl_products_a223306
                SET fld_product_num = :new_product_num,
                    fld_product_name = :product_name,
                    fld_product_price = :product_price,
                    fld_product_category = :product_category,
                    fld_product_weight_capacity = :product_weight_capacity,
                    fld_product_quantity = :product_quantity,
                    fld_product_image = :product_image
                WHERE fld_product_num = :original_product_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_product_num',   $data['original_product_num'],    PDO::PARAM_STR);
        $stmt->bindValue(':new_product_num',         $data['product_num'],             PDO::PARAM_STR);
        $stmt->bindValue(':product_name',            $data['product_name'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_price',           $data['product_price']);
        $stmt->bindValue(':product_category',        $data['product_category'],        PDO::PARAM_STR);
        $stmt->bindValue(':product_weight_capacity', $data['product_weight_capacity'], PDO::PARAM_STR);
        $stmt->bindValue(':product_quantity',        $data['product_quantity'],        PDO::PARAM_INT);
        $stmt->bindValue(':product_image',           $data['product_image'] ?? '',     PDO::PARAM_STR);

        return $stmt->execute();
    }

    // DELETE a record
    public function delete($id) {
        $sql = "DELETE FROM tbl_products_a223306 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_num', $id, PDO::PARAM_STR);
        $result = $stmt->execute();
        return $result;
    }
}
?>