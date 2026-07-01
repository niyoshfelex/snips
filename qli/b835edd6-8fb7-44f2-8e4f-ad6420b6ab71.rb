class ApplicationController < ActionController::Base
protect_from_forgery with: :exception
end
class UsersController < ApplicationController
def update
con = Mysql.new 'localhost', 'user', 'pwd'
stmt = con.prepare('UPDATE users SET name = ? WHERE id = ?')
stmt.execute(params[:name], params[:id])
con.close
end
end
