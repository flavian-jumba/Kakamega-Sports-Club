import { useState } from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { Button } from "@/components/ui/button";
import { Calendar, MapPin, Users, Trophy } from "lucide-react";

const Events = () => {
  const [activeFilter, setActiveFilter] = useState("upcoming");

  const events = [
    {
      id: 1,
      title: "Annual Golf Championship",
      date: "March 15-17, 2024",
      category: "Golf",
      status: "upcoming",
      location: "Championship Course",
      participants: "120 Players",
      description:
        "Join us for our prestigious annual golf championship featuring three days of competitive play and networking.",
      image: "https://images.unsplash.com/photo-1535131749006-b7f58c99034b?w=800&q=80",
    },
    {
      id: 2,
      title: "Tennis Tournament Series",
      date: "April 5-7, 2024",
      category: "Tennis",
      status: "upcoming",
      location: "Tennis Courts",
      participants: "64 Players",
      description:
        "Professional tennis tournament open to all skill levels with exciting prizes and recognition.",
      image: "https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?w=800&q=80",
    },
    {
      id: 3,
      title: "Swimming Gala",
      date: "May 12, 2024",
      category: "Swimming",
      status: "upcoming",
      location: "Olympic Pool",
      participants: "Open to All",
      description:
        "Annual swimming competition featuring various age categories and stroke events.",
      image: "https://images.unsplash.com/photo-1519315901367-f34ff9154487?w=800&q=80",
    },
    {
      id: 4,
      title: "Member Appreciation Gala",
      date: "June 20, 2024",
      category: "Social",
      status: "upcoming",
      location: "Clubhouse",
      participants: "All Members",
      description:
        "An elegant evening celebrating our members with fine dining, live entertainment, and awards.",
      image: "https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800&q=80",
    },
  ];

  const filters = [
    { value: "upcoming", label: "Upcoming" },
    { value: "ongoing", label: "Ongoing" },
    { value: "past", label: "Past" },
  ];

  const filteredEvents = events.filter((event) => event.status === activeFilter);

  return (
    <div className="min-h-screen">
      <Navbar />

      {/* Hero Section */}
      <section className="pt-32 pb-20 bg-gradient-to-b from-muted/30 to-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-3xl mx-auto space-y-6">
            <span className="text-gold font-medium tracking-widest uppercase text-sm">
              Competitions & Celebrations
            </span>
            <h1 className="text-5xl md:text-6xl font-serif font-bold text-forest-green">
              Events & Tournaments
            </h1>
            <p className="text-xl text-muted-foreground leading-relaxed">
              Join us for exciting competitions, social gatherings, and exclusive member
              events throughout the year.
            </p>
          </div>
        </div>
      </section>

      {/* Filter Tabs */}
      <section className="py-8 bg-white border-b">
        <div className="container mx-auto px-6">
          <div className="flex justify-center gap-4">
            {filters.map((filter) => (
              <button
                key={filter.value}
                onClick={() => setActiveFilter(filter.value)}
                className={`px-6 py-3 rounded-full font-medium smooth-transition ${
                  activeFilter === filter.value
                    ? "bg-forest-green text-white shadow-lg"
                    : "bg-muted text-foreground hover:bg-muted/80"
                }`}
              >
                {filter.label}
              </button>
            ))}
          </div>
        </div>
      </section>

      {/* Events Grid */}
      <section className="py-16 bg-white">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {filteredEvents.map((event) => (
              <div
                key={event.id}
                className="group rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl luxury-hover"
              >
                {/* Event Image */}
                <div className="relative h-64 overflow-hidden">
                  <img
                    src={event.image}
                    alt={event.title}
                    className="w-full h-full object-cover smooth-transition group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-charcoal/80 to-transparent" />
                  <div className="absolute top-4 right-4">
                    <span className="px-4 py-2 rounded-full bg-gold text-charcoal text-sm font-semibold">
                      {event.category}
                    </span>
                  </div>
                </div>

                {/* Event Details */}
                <div className="p-8 space-y-4">
                  <h3 className="text-2xl font-serif font-bold text-forest-green">
                    {event.title}
                  </h3>
                  
                  <div className="space-y-2">
                    <div className="flex items-center gap-2 text-muted-foreground">
                      <Calendar size={16} className="text-gold" />
                      <span className="text-sm">{event.date}</span>
                    </div>
                    <div className="flex items-center gap-2 text-muted-foreground">
                      <MapPin size={16} className="text-gold" />
                      <span className="text-sm">{event.location}</span>
                    </div>
                    <div className="flex items-center gap-2 text-muted-foreground">
                      <Users size={16} className="text-gold" />
                      <span className="text-sm">{event.participants}</span>
                    </div>
                  </div>

                  <p className="text-muted-foreground leading-relaxed">
                    {event.description}
                  </p>

                  <Button className="w-full bg-forest-green hover:bg-forest-green-light text-white rounded-full mt-4">
                    Register Now
                  </Button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-20 bg-gradient-to-br from-forest-green to-forest-green-light">
        <div className="container mx-auto px-6 text-center">
          <div className="max-w-2xl mx-auto space-y-6">
            <Trophy className="w-16 h-16 mx-auto text-gold" />
            <h2 className="text-4xl font-serif font-bold text-white">
              Don't Miss Out on Upcoming Events
            </h2>
            <p className="text-xl text-white/90">
              Stay updated with our latest events and exclusive member tournaments.
              Register early to secure your spot.
            </p>
            <Button
              size="lg"
              className="bg-gold hover:bg-gold-light text-charcoal font-semibold px-8 py-4 rounded-full text-lg shadow-lg hover:scale-105 smooth-transition"
            >
              View Event Calendar
            </Button>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Events;
