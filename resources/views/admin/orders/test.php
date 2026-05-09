class Singleton {
    private static $instance = null;
     private function __construct() {}
     public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Singleton();
        }
        return self::$instance;
    }
}
 $instance1 = Singleton::getInstance();
$instance2 = Singleton::getInstance();
echo spl_object_id($instance1) === spl_object_id($instance2) ? "Same" : "Different";

container in bootstrap , flex in css   
diff between echo and print_r  
number pattern (incremental triangle).

employee table
id    
first_name    
last_name    
salary    
department_id

employee_projects table
employee_id    
project_id

projects Table:
id    
title    
start_date    
end_date    
budget



3 lowest emplyed paid completed atlst 2 projects 



select * from emplyee   left join employee project on emplyee.id= emplyee_projects.emplyee_id 
emplyee_project left join projrects on emplyee_projects. project_id=projects.id
 
Order by salary desc 
limit 3;
