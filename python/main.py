# python -m pip install pymysql flask_sqlalchemy cryptography
import os, sys, io, json, csv
import pandas as pd
import joblib
from datetime import datetime
from flask import Flask, request, jsonify, send_from_directory
from flask_sqlalchemy import SQLAlchemy
from sqlalchemy import text
from flask_cors import CORS
from dotenv import load_dotenv

# Initialization
app = Flask(__name__)
CORS(app)  # Must use CORS, bcs this is Frontend–Backend separation (API-based architecture)
load_dotenv()  # Load environment
# model = joblib.load("forecast_model.pkl")  # Load AI model

# Database configurations
current_dir = os.path.dirname(os.path.abspath(__file__))  # Get current folder path
parent_dir = os.path.dirname(current_dir)  # Go up one level to parent directory
sys.path.append(parent_dir)  # Add parent directory to Python's search path
from db_config.config import Config
app.config.from_object(Config)  # Tell Flask to use database config
db = SQLAlchemy(app)  # Initialize database

def test_db():
  try:
    with app.app_context():
      db.session.execute(text("SELECT 1"))
      return "🟢 Connected to XAMPP MySQL successfully!"
  except Exception as e:
    return f"🔴 Connection failed: {str(e)}"

def get_sales_data():
  sales_data = os.path.join(os.path.dirname(os.path.abspath(__file__)), "Sales_Data_2025.xlsx")
  df = pd.read_excel(sales_data, sheet_name=None, nrows=3000)
  df = pd.concat(df.values(), ignore_index=True)  # Combine all sheets as ONE
  df["Order Datetime"] = pd.to_datetime(df["Order Datetime"], format="mixed")
  df["Day"] = df["Order Datetime"].dt.day.astype("int")
  df["Month"] = df["Order Datetime"].dt.month.astype("int")
  df["Year"] = df["Order Datetime"].dt.year.astype("int")
  return df

# Get prediction graph data
@app.route("/prediction/graph", methods=["GET"])
def prediction_graph_data():
  inv_graph = request.args.get("forecastInvId")
  if not inv_graph:  # Check input data
    return jsonify({"error": "Missing id parameter"})
  try:
    query = text("SELECT inv_id, inv_name FROM Inventory WHERE inv_id = :target_id")
    result = db.session.execute(query, {"target_id": inv_graph})
    row = result.fetchone()  # Must specially declare !! [.fetchone()/.fetchall() only run once, 2nd time run fetch nothing]
    if row:  # If got records fetched
      data = dict(zip(result.keys(), row))
      # data = [dict(zip(result.keys(), row)) for row in rows]
      df = get_sales_data()
      df = df.groupby("Month")["Quantity"].sum().to_frame()  # df is a Series; .to_frame() = Convert back to dataframe;
      data["monthly_qty"] = df["Quantity"].tolist()  # .to_list() = Compile into a list -> Then append data to json
      return jsonify({"record": data})
    else:
      return jsonify({"not_found": f'"{inv_graph}" not found'})
  except Exception as e:
    print(e)
    return jsonify({"error": f"Failed to retrieve data: {str(e)}"})

# Get sales data
@app.route("/report-data/sales_details", methods=["GET"])
def sales_data():
  day = 5 # request.args.get("date").day # datetime.now().day
  month = 5 # request.args.get("date").month # datetime.now().month
  year = 2025 # request.args.get("date").year # datetime.now().year
  mode = request.args.get("periodicity")
  data = {}  # Define a json container
  df = get_sales_data()

  data["ytd_total_sales"] = (df[df["Year"] == year]["Quantity"] * df[df["Year"] == year]["Unit Price"]).sum()
  match mode:
    case "daily":
      filtered = df[(df["Order Datetime"].dt.day == day) &
                    (df["Order Datetime"].dt.month == month) &
                    (df["Order Datetime"].dt.year == year)]
    case "monthly":
      filtered = df[(df["Order Datetime"].dt.month == month) &
                    (df["Order Datetime"].dt.year == year)]
    case "yearly":
      filtered = df[df["Order Datetime"].dt.year == year]
    case _:  # Default case
      print("Missing periodicity")
      filtered = None
  if filtered is not None and not filtered.empty:
    grouped = filtered.groupby("Product Name")["Quantity"].sum()
    top_product = grouped.idxmax()   # product name
    top_qty = grouped.max()          # quantity sold
    data["top_sell"] = {"product": f"{top_product}", "qty": float(top_qty)}
  # aov = total revenue / number of orders placed

  return jsonify(data)

# Get report graph
@app.route("/report-data/report_graph", methods=["GET"])
def report_graph():
  mode = "daily"#request.args.get("periodicity")
  year = datetime.now().year #request.args.get("date").year
  df = get_sales_data()
  match mode:
    case "daily":
      print()
    case "monthly":
      df = df.groupby("Month")["Quantity"].sum().to_frame()
    case "yearly":
      df = df.groupby("Year")["Quantity"].sum().to_frame()
    case _:  # Default case
      return "Periodicity Error"
  return jsonify()

if __name__ == "__main__":
  print(test_db())  # Test database connection
  # use_reloader=False -> prevents Flask trying to kill the interactive session
  app.run(port=5000, debug=True, use_reloader=False)
  # with app.app_context():  # For debugging, test output on terminal
  #   sales_data()