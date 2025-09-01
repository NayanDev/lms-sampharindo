import mysql.connector

class ControllerMaker():

    def __init__(self):
        self.global_name = "master-feedback" # (string) your route "master-role"
        self.primary_key = "id" # (string) your id
        self.tablename = "master_feedbacks" # (string) your table name
        self.connection = "idev_lms_sampharindo" # (string) your db connection
        self.folderSpace = "" # (string) your folder \Folder
        self.exclude_fields = ['id', 'created_at', 'updated_at'] # (array)
        self.key_imports = ['id']

    def get_sql_col(self):
        mydb = mysql.connector.connect(
                        host="localhost",
                        user="root",
                        password="",
                        database=self.connection,
                    )

        try:
            cursor = mydb.cursor()

            cursor.execute("SHOW COLUMNS FROM "+self.tablename)

            arr_res = []
            for cur in cursor.fetchall():
                column_name = cur[0]
                col_type = cur[1].split("(")[0]
                arr_res.append({"column" : column_name, "type" : col_type})

            cursor.close()
            mydb.close()

            return arr_res

        except Exception as Ex:
            print(Ex)


    def table_header(self):
        str_header = ""
        str_header += "  ['name' => 'No', 'column' => '#', 'order' => true],\n"
        for element in self.get_sql_col():
            head_name = element["column"].capitalize().replace("_", " ")
            head_col = element["column"]

            str_header += "  ['name' => '"+head_name+"', 'column' => '"+head_col+"', 'order' => true],\n"

        str_header += ""

        return str_header


    def search_section(self):
        str_f = ""

        index = 0
        for element in self.get_sql_col():
            head_col = element["column"]
            if head_col not in self.exclude_fields:
                if index == 0:
                    str_f += "$query->where('"+head_col+"', 'LIKE', '%' . $orThose . '%');\n"
                else:
                    str_f += "$query->orWhere('"+head_col+"', 'LIKE', '%' . $orThose . '%');\n"
                index += 1

        return str_f


    def request_section(self):
        str_f = ""

        for element in self.get_sql_col():
            head_col = element["column"]

            if head_col not in self.exclude_fields:
                if "_" in element["column"]:
                    head_col = ""
                    i = 0
                    for varname in element["column"].split('_'):
                        if i == 0:
                            head_col += varname
                        else :
                            head_col += varname.capitalize()
                        i += 1

                str_f += "$"+head_col+" = $request->"+element["column"]+";\n"
            
        return str_f


    def store_section(self):
        str_f = ""

        for  element in self.get_sql_col():
            head_col = element["column"]

            if head_col not in self.exclude_fields:
                if "_" in element["column"]:
                    head_col = ""
                    i = 0
                    for varname in element["column"].split('_'):
                        if i == 0:
                            head_col += varname
                        else :
                            head_col += varname.capitalize()
                        i += 1

                str_f += "$insert->"+element["column"]+" = $"+head_col+";\n"

        return str_f


    def update_section(self):
        str_f = ""

        for element in self.get_sql_col():
            head_col = element["column"]
            if head_col not in self.exclude_fields:
                if "_" in element["column"]:
                    head_col = ""
                    i = 0
                    for varname in element["column"].split('_'):
                        if i == 0:
                            head_col += varname
                        else :
                            head_col += varname.capitalize()
                        i += 1

                str_f += "$change->"+element["column"]+" = $"+head_col+";\n"

        return str_f


    def field_maker(self):
        type_to_field = {
                'int': 'number',
                'varchar': 'text',
                'decimal': 'number',
                'date': 'date',
                'datetime': 'datetime',
                'bigint': 'number',
            }

        str_field = ""
        for element in self.get_sql_col():
            
            if element["column"] not in self.exclude_fields:
                head_name = element["column"].capitalize().replace("_", " ")
                head_col = element["column"]

                mtype = "text"
                if element["type"] in type_to_field:
                    mtype = type_to_field[element["type"]]

                str_field += "  [\n"
                str_field += "      'type' => '"+mtype+"',\n"
                str_field += "      'label' => '"+head_name+"',\n"
                str_field += "      'name' => '"+head_col+"',\n"
                str_field += "      'class' => 'col-md-12 my-2',\n"
                str_field += "      'value' => (isset($edit)) ? $edit->"+head_col+" : ''\n"
                str_field += "  ],\n"

        str_field += ""

        return str_field
    

    def fillable_section(self):
        str_f = ""

        for element in self.get_sql_col():
            head_col = element["column"]
            if head_col not in self.exclude_fields:
                str_f += "'"+head_col+"',"

        return str_f
    
    
    def row_import_section(self):
        str_f = ""

        for element in self.get_sql_col():
            head_col = element["column"]

            if head_col not in self.exclude_fields:
                if "_" in element["column"]:
                    head_col = ""
                    i = 0
                    for varname in element["column"].split('_'):
                        if i == 0:
                            head_col += varname
                        else :
                            head_col += varname.capitalize()
                        i += 1

                str_f += "$"+head_col+" = $row['"+element["column"]+"'];\n"
            
        return str_f


    def key_import_section(self):
        str_f = ""

        for element in self.key_imports:
            head_col = element
            if "_" in element:
                head_col = ""
                i = 0
                for varname in element.split('_'):
                    if i == 0:
                        head_col += varname
                    else :
                        head_col += varname.capitalize()
                    i += 1

            str_f += "'"+element+"' => $"+head_col+",\n"
            
        return str_f
    

    def isset_logic_section(self):
        str_f = ""

        for element in self.key_imports:
            head_col = element
            if "_" in element:
                head_col = ""
                i = 0
                for varname in element.split('_'):
                    if i == 0:
                        head_col += varname
                    else :
                        head_col += varname.capitalize()
                    i += 1

            str_f += " isset($"+head_col+") &&"
            
        return str_f[:-2]
    

    def field_import_section(self):
        str_f = ""

        for element in self.get_sql_col():
            head_col = element["column"]

            if head_col not in self.exclude_fields:
                if "_" in element["column"]:
                    head_col = ""
                    i = 0
                    for varname in element["column"].split('_'):
                        if i == 0:
                            head_col += varname
                        else :
                            head_col += varname.capitalize()
                        i += 1

                str_f += "'"+element["column"]+"' => $"+head_col+",\n"
            
        return str_f


    def create(self):
        fin = open("DefaultController.php", "rt")
        small_name = self.global_name
        capitalize_name = self.global_name.replace("-", " ").capitalize()

        model_ctrl = ""
        i = 0
        for varname in small_name.split('-'):
            if i == 0:
                model_ctrl += varname.capitalize()
            else :
                model_ctrl += varname.capitalize()
            i += 1

        fout = open("../app/Http/Controllers"+self.folderSpace.replace("\\","/")+"/"+model_ctrl+"Controller.php", "wt")
        #for each line in the input file
        for line in fin:
            #read replace the string and write to output file
            replaced = line.replace('DefaultModel', model_ctrl)
            replaced = replaced.replace('DefaultController', model_ctrl+"Controller")
            replaced = replaced.replace('dbConnection', self.connection)
            replaced = replaced.replace('DefaultTitle', capitalize_name)
            replaced = replaced.replace('DefaultImport', model_ctrl+"Import")
            replaced = replaced.replace('default-route', small_name)
            replaced = replaced.replace('primaryKey', self.primary_key)
            replaced = replaced.replace('\FolderSpace', self.folderSpace)
            replaced = replaced.replace('/* table-header-section */', self.table_header())
            replaced = replaced.replace('/* field-section */', self.field_maker())
            replaced = replaced.replace('/* loop-search-section */', self.search_section())
            replaced = replaced.replace('/* request-section */', self.request_section())
            replaced = replaced.replace('/* loop-store-section */', self.store_section())
            replaced = replaced.replace('/* loop-update-section */', self.update_section())

            fout.write(replaced)
            
        #close input and output files
        fin.close()
        fout.close()

        fmodel = open("DefaultModel.php", "rt")
        fmodelout = open("../app/Models"+self.folderSpace.replace("\\","/")+"/"+model_ctrl+".php", "wt")

        #for each line in the input file
        for line in fmodel:
            #read replace the string and write to output file
            replaced = line.replace('DefaultModel', model_ctrl)
            replaced = replaced.replace('dbConnection', self.connection)
            replaced = replaced.replace('dbTable', self.tablename)
            replaced = replaced.replace('mPrimaryKey', self.primary_key)
            replaced = replaced.replace('default-route', small_name)
            replaced = replaced.replace('\FolderSpace', self.folderSpace)
            replaced = replaced.replace('/* loop-fillable-section */', self.fillable_section())
            fmodelout.write(replaced)
            
        #close input and output files
        fmodel.close()
        fmodelout.close()


        fimport = open("DefaultImport.php", "rt")
        fimportout = open("../app/Imports/"+model_ctrl+"Import.php", "wt")

        #for each line in the input file
        for line in fimport:
            #read replace the string and write to output file
            replaced = line.replace('DefaultImport', model_ctrl+"Import")
            replaced = replaced.replace('DefaultModel', model_ctrl)
            replaced = replaced.replace('\FolderSpace', self.folderSpace)
            replaced = replaced.replace('/* request-row-import-section */', self.row_import_section())
            replaced = replaced.replace('/* request-isset-logic-section */', self.isset_logic_section())
            replaced = replaced.replace('/* request-key-import-section */', self.key_import_section())
            replaced = replaced.replace('/* request-field-import-section */', self.field_import_section())
            fimportout.write(replaced)
            
        #close input and output files
        fimport.close()
        fimportout.close()

        routes = "Route::resource('"+small_name+"', "+model_ctrl+"Controller::class);\n"
        routes += "Route::get('"+small_name+"-api', ["+model_ctrl+"Controller::class, 'indexApi'])->name('"+small_name+".listapi');\n"
        routes += "Route::get('"+small_name+"-export-pdf-default', ["+model_ctrl+"Controller::class, 'exportPdf'])->name('"+small_name+".export-pdf-default');\n"
        routes += "Route::get('"+small_name+"-export-excel-default', ["+model_ctrl+"Controller::class, 'exportExcel'])->name('"+small_name+".export-excel-default');\n"
        routes += "Route::post('"+small_name+"-import-excel-default', ["+model_ctrl+"Controller::class, 'importExcel'])->name('"+small_name+".import-excel-default');\n"
        routes += "Copy code above to your routes"

        print(routes)

if __name__ == '__main__':
    ControllerMaker().create()
    