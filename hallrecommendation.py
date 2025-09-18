from flask import Flask, request, jsonify
import joblib
import numpy as np

app = Flask(__name__)

# Load model and encoders
model = joblib.load('hall_recommender.pkl')
le_event = joblib.load('le_event.pkl')
le_hall = joblib.load('le_hall.pkl')
mlb_amenities = joblib.load('mlb_amenities.pkl')

@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    
    # Encode event type
    event = le_event.transform([data['event_type']])[0]
    
    # Encode amenities (expects list, e.g., ["wifi", "parking"])
    amenities_list = data['amenities']
    amenities_encoded = mlb_amenities.transform([amenities_list])[0]  # binary vector
    
    # Other features
    guest_count = data['guest_count']
    cost = data['cost_of_hall']
    rating = data['rating']
    
    # Build feature vector → concatenate scalar + amenities vector
    features = np.hstack([[event, guest_count, cost, rating], amenities_encoded])
    features = features.reshape(1, -1)
    
    # Predict hall
    pred = model.predict(features)
    hall_name = le_hall.inverse_transform(pred)

    print("Hall has been recommended")
    return jsonify({'recommended_hall': hall_name[0]})

if __name__ == '__main__':
    app.run(port=5000)
