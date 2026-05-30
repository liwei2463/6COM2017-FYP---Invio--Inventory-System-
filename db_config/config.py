class Config:
  DB_HOST = "localhost"
  DB_USER = "root"
  DB_PASSWORD = ""
  DB_NAME = "Invio"
  
  # Combine them into the connection string Flask needs
  SQLALCHEMY_DATABASE_URI = f"mysql+pymysql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}/{DB_NAME}"
  SQLALCHEMY_TRACK_MODIFICATIONS = False