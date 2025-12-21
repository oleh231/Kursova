require 'sinatra'
require 'sinatra/reloader' if development?
require_relative 'models/princ_of_work'
require_relative 'models/sphere_of_service'
require_relative 'models/property'
require_relative 'models/air_dryer'

enable :sessions

# Middleware для перевірки авторизації
before do
  pass if request.path_info == '/login'
  redirect '/login' unless session[:user]
end

# --- Маршрути ---

get '/' do
  redirect '/AirDryers'
end

get '/login' do
  erb :login, locals: { error: nil }
end

post '/login' do
  if params[:login] == 'user' && params[:password] == '111111'
    session[:user] = 'user'
    redirect '/AirDryers'
  else
    erb :login, locals: { error: "Неправильний логін або пароль!" }
  end
end

get '/logout' do
  session.clear
  redirect '/login'
end

get '/AirDryers' do
  @list = AirDryer.all
  erb :air_dryers
end

get '/PrincsOfWork' do
  @list = PrincOfWork.all
  erb :princs_of_work
end

get '/SpheresOfService' do
  @list = SphereOfService.all
  erb :spheres_of_service
end

get '/Properties' do
  @list = Property.all
  erb :properties
end