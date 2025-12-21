require 'mysql2'

class DBConnect
  def self.client
    @client ||= Mysql2::Client.new(
      host: "localhost",
      username: "OlKu",
      password: "passwordoleh",
      database: "db_airdryers",
      symbolize_keys: true
    )
  end
end