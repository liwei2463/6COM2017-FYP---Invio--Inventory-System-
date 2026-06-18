# python -m pip install pymysql flask_sqlalchemy cryptography
import os, sys, io, json, csv, webbrowser
from datetime import datetime
from threading import Timer
import numpy as np
import pandas as pd
import torch
import torch.nn as nn
from pathlib import Path
from flask import Flask, request, jsonify, send_from_directory
from flask_sqlalchemy import SQLAlchemy
from sqlalchemy import text
from flask_cors import CORS
from dotenv import load_dotenv
from sklearn.preprocessing import MinMaxScaler
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))  # Go up one level to parent directory
MODEL_PATH = Path(__file__).with_name("lstm_model(5,50,2,1).pth")

# Initialization
app = Flask(__name__, static_folder="BASE_DIR")
CORS(app)  # Must use CORS, bcs this is Frontend–Backend separation (API-based architecture)
load_dotenv()  # Load environment(from .env file) [for future API keys, database config]

# @app.route("/")
# def home():  # Redirect to main page (Serve HTML)
#   return send_from_directory("..", "invio-stock_record.php")  # Cannot serve PHP

# @app.route("/<path:path>")
# def serve_file(path):
#   return send_from_directory("..", path)

# Database configurations
sys.path.append(BASE_DIR)  # Add parent directory to Python's search path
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
  df["Hour"] = df["Order Datetime"].dt.hour.astype("int")
  df["Day"] = df["Order Datetime"].dt.day.astype("int")
  df["Week"] = (df["Order Datetime"].dt.dayofyear // 7) + 1
  df["Month"] = df["Order Datetime"].dt.month.astype("int")
  df["Year"] = df["Order Datetime"].dt.year.astype("int")
  return df

class LSTMModel(nn.Module):
  def __init__(self, input_size, hidden_size, num_layers, output_size, dropout=0.3):
    super(LSTMModel, self).__init__()
    self.lstm = nn.LSTM(
      input_size=input_size,
      hidden_size=hidden_size,
      num_layers=num_layers,
      dropout=dropout if num_layers > 1 else 0,
      batch_first=True,
    )
    self.fc = nn.Linear(hidden_size, output_size)
    self.hidden_dim = hidden_size
    self.num_layers = num_layers
  def forward(self, x, h0=None, c0=None):
    if h0 is None or c0 is None:
      h0 = torch.zeros(self.num_layers, x.size(0), self.hidden_dim).to(x.device)
      c0 = torch.zeros(self.num_layers, x.size(0), self.hidden_dim).to(x.device)
    out, _ = self.lstm(x, (h0, c0))
    return self.fc(out[:, -1, :])

def load_saved_model():
  if not MODEL_PATH.exists():
    raise FileNotFoundError(f"Model file not found: {MODEL_PATH}")
  checkpoint = torch.load(MODEL_PATH, map_location="cpu")
  if isinstance(checkpoint, dict) and "state_dict" in checkpoint:
    model = LSTMModel(input_size=5, hidden_size=50, num_layers=2, output_size=1)
    model.load_state_dict(checkpoint["state_dict"])
  else:
    model = checkpoint
  # model.eval()
  return model
load_model = load_saved_model()

def make_prediction():
  df = get_sales_data()
  df = df.groupby(["Order Datetime", "Product ID"]).agg({"Quantity": "sum", "Unit Price": "mean"}).reset_index()
  df["Day"] = df["Order Datetime"].dt.day.astype("int")
  df["Day of Week"] = df["Order Datetime"].dt.dayofweek
  df["Month"] = df["Order Datetime"].dt.month.astype("int")
  df = df.dropna().sort_values("Order Datetime").reset_index(drop=True)

  split = int(len(df) * 0.8)
  train_df = df[:split].reset_index(drop=True)
  val_df = df[split:].reset_index(drop=True)

  x_train_df = train_df.drop(columns=["Product ID", "Order Datetime", "Quantity"])
  x_val_df = val_df.drop(columns=["Product ID", "Order Datetime", "Quantity"])
  y_train_df = train_df[["Quantity"]]
  y_val_df = val_df[["Quantity"]]

  x_scaler = MinMaxScaler()
  y_scaler = MinMaxScaler()
  x_train_scaled = x_scaler.fit_transform(x_train_df)
  x_val_scaled = x_scaler.transform(x_val_df)
  y_train_scaled = y_scaler.fit_transform(y_train_df)
  y_val_scaled = y_scaler.transform(y_val_df)

  train_scaled = np.concatenate([y_train_scaled, x_train_scaled], axis=1)
  val_scaled = np.concatenate([y_val_scaled, x_val_scaled], axis=1)

  window_size = 30
  def create_sequences(data, window_size):
    x, y = [], []
    for i in range(len(data) - window_size):
      x.append(data[i : i + window_size, :])
      y.append(data[i + window_size, 0])
    return np.array(x), np.array(y)

  x_train, y_train = create_sequences(train_scaled, window_size)
  x_val, y_val = create_sequences(val_scaled, window_size)

  x_train_tensors = torch.tensor(x_train, dtype=torch.float32)
  y_train_tensors = torch.tensor(y_train, dtype=torch.float32).view(-1, 1)
  x_val_tensors = torch.tensor(x_val, dtype=torch.float32)
  y_val_tensors = torch.tensor(y_val, dtype=torch.float32).view(-1, 1)

  load_model.eval()
  with torch.no_grad():
    train_predict = load_model(x_train_tensors).detach().numpy()
    test_predict = load_model(x_val_tensors).detach().numpy()

  train_predict = y_scaler.inverse_transform(train_predict).reshape(-1)
  test_predict = y_scaler.inverse_transform(test_predict).reshape(-1)

  actual = df.groupby("Month")["Quantity"].sum()

  train_pred_df = pd.DataFrame({
    "Month": train_df["Month"].iloc[window_size : window_size + len(train_predict)].values,
    "Pred": train_predict,
  })
  train_by_month = train_pred_df.groupby("Month")["Pred"].sum()

  test_pred_df = pd.DataFrame({
    "Month": val_df["Month"].iloc[window_size : window_size + len(test_predict)].values,
    "Pred": test_predict,
  })
  test_by_month = test_pred_df.groupby("Month")["Pred"].sum()

  train_plot = actual.copy().astype(float) * np.nan
  test_plot = actual.copy().astype(float) * np.nan
  train_plot.loc[train_by_month.index] = train_by_month.values
  test_plot.loc[test_by_month.index] = test_by_month.values

  return {
    "labels": list(range(1, 13)),
    "actual": [float(v) for v in actual.tolist()],
    "train_plot": [float(v) if pd.notna(v) else None for v in train_plot.tolist()],
    "test_plot": [float(v) if pd.notna(v) else None for v in test_plot.tolist()],
  }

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
      # pred_data = make_prediction()
      # data["monthly_qty"] = pred_data["actual"]
      # data["forecast"] = {
      #   "labels": pred_data["labels"],
      #   "actual": pred_data["actual"],
      #   "train_plot": pred_data["train_plot"],
      #   "test_plot": pred_data["test_plot"],
      # }
      return jsonify({"record": data})
    else:
      return jsonify({"not_found": f'"{inv_graph}" not found'})
  except Exception as e:
    print(e)
    return jsonify({"error": f"Failed to retrieve data: {str(e)}"})

# Get sales data
@app.route("/report-data/sales_details", methods=["GET"])
def sales_data():
  date_obj = datetime.strptime(request.args.get("date"), "%Y-%m-%d") # "2025-04-05"
  day = date_obj.day  # datetime.now().day
  # week = date_obj.isocalendar().week
  month = date_obj.month  # datetime.now().month
  year = date_obj.isocalendar().year  # datetime.now().year
  mode = request.args.get("periodicity")
  data = {}  # Define a json container
  df = get_sales_data()
  # Daily/ Weekly/ Monthly/ Yearly Top Sales
  match mode:
    case "daily":
      filtered_df = df[(df["Day"] == day) &
        (df["Month"] == month) & (df["Year"] == year)]
    # case "weekly":
    #   filtered_df = df[(df["Month"] == month) & (df["Year"] == year)]
    case "monthly":
      filtered_df = df[(df["Month"] == month) & (df["Year"] == year)]
    case "yearly":
      filtered_df = df[df["Year"] == year]
    case _:  # Default case
      print("Error: Missing periodicity")
      filtered_df = None
  if filtered_df is not None and not filtered_df.empty:
    # Total Sales
    filtered_df["Revenue"] = filtered_df["Quantity"] * filtered_df["Unit Price"]
    data["sales_revenue"] = filtered_df["Revenue"].sum()  # Daily/Monthly/Yearly Sales Revenue
    grouped = filtered_df.groupby("Product Name")["Quantity"].sum()
    # Top Selling Product & its Quantity
    data["top_sell"] = {"product": f"{grouped.idxmax()}", "qty": float(grouped.max())}
  # aov = total revenue / number of orders placed
  return jsonify(data)

# Get report graph
@app.route("/report-data/report_graph", methods=["GET"])
def report_graph():
  date_obj = datetime.strptime(request.args.get("date"), "%Y-%m-%d")
  day = date_obj.day
  month = date_obj.month
  year = date_obj.isocalendar().year
  mode = request.args.get("periodicity")
  data = {}
  df = get_sales_data()
  match mode:
    case "daily":
      periodicity_df = df[(df["Day"] == day)
        & (df["Month"] == month) & (df["Year"] == year)]  # Focus data range to specific day
      sum_qty_df = periodicity_df.groupby("Hour")["Quantity"].sum()
    case "monthly":
      periodicity_df = df[(df["Month"] == month) & (df["Year"] == year)]
      sum_qty_df = periodicity_df.groupby("Day")["Quantity"].sum()
    case "yearly":
      periodicity_df = df[df["Year"] == year]
      sum_qty_df = periodicity_df.groupby("Month")["Quantity"].sum()
    case _:  # Default case
      return {"error": "Error: Missing periodicity"}
  data["sales_bar"] = {"label": sum_qty_df.index.astype(str).tolist(), "result": sum_qty_df.tolist()}
  top5 = periodicity_df.groupby("Product Name")["Quantity"].sum().nlargest(5)  # Top 5 Products
  data["top5_pie"] = {"label": top5.index.tolist(), "result": top5.tolist()}
  return jsonify(data)

if __name__ == "__main__":
  print(test_db())  # Test database connection
  # Timer(1, lambda: webbrowser.open("http://127.0.0.1:5000")).start()  # Auto open browser after 1sec (wait Flask server to start))
  app.run(port=5000, debug=True, use_reloader=False)  # use_reloader=False -> prevents Flask trying to kill the interactive session
  # with app.app_context():  # For debugging, test output on terminal
  #   print(report_graph().get_json())